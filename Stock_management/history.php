<?php
// history.php
require_once 'includes/header.php';
require_once 'config/db.php';

// Pagination variables
$limit = 20; // records per page
$page = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter variables
$type_filter = $_GET['type'] ?? '';
$searchQuery = $_GET['search'] ?? '';

// Build Query with filters
$queryStr = "
    SELECT t.*, i.name as item_name, i.sku as item_sku, u.username as user_name 
    FROM transactions t
    JOIN items i ON t.item_id = i.id
    JOIN users u ON t.user_id = u.id
    WHERE 1=1
";
$params = [];

if ($type_filter === 'IN' || $type_filter === 'OUT') {
    $queryStr .= " AND t.type = ?";
    $params[] = $type_filter;
}

if (!empty($searchQuery)) {
    $queryStr .= " AND (i.name LIKE ? OR t.reference_note LIKE ?)";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
}

// Get total for pagination
$countStmt = $pdo->prepare(str_replace('SELECT t.*, i.name as item_name, i.sku as item_sku, u.username as user_name', 'SELECT COUNT(*)', $queryStr));
$countStmt->execute($params);
$total_records = $countStmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

// Add Order and Limit
$queryStr .= " ORDER BY t.transaction_date DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($queryStr);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

require_once 'includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden bg-gray-50">
    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 z-10">
        <h2 class="text-xl font-semibold text-gray-800">Transaction History</h2>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
        
        <!-- Filter Bar -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
            <form method="GET" class="flex flex-col md:flex-row md:items-end gap-4">
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Search Items/Notes</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($searchQuery); ?>" class="pl-10 shadow-sm appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Search...">
                    </div>
                </div>
                
                <div class="w-full md:w-48">
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Transaction Type</label>
                    <select name="type" class="shadow-sm appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                        <option value="">All Types</option>
                        <option value="IN" <?php echo $type_filter === 'IN' ? 'selected' : ''; ?>>Stock In Only</option>
                        <option value="OUT" <?php echo $type_filter === 'OUT' ? 'selected' : ''; ?>>Stock Out Only</option>
                    </select>
                </div>
                
                <div>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-6 rounded shadow-sm transition-colors w-full md:w-auto">
                        Apply Filters
                    </button>
                </div>
                <?php if(!empty($searchQuery) || !empty($type_filter)): ?>
                <div>
                    <a href="history.php" class="inline-block text-center bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded shadow-sm transition-colors w-full md:w-auto">
                        Clear
                    </a>
                </div>
                <?php endif; ?>
            </form>
        </div>

        <!-- History Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-semibold">
                        <tr>
                            <th class="px-6 py-4 tracking-wider">Date & Time</th>
                            <th class="px-6 py-4 tracking-wider">Item (SKU)</th>
                            <th class="px-6 py-4 tracking-wider">Type</th>
                            <th class="px-6 py-4 tracking-wider text-right">Quantity</th>
                            <th class="px-6 py-4 tracking-wider">Note / Reference</th>
                            <th class="px-6 py-4 tracking-wider">Recorded By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if(empty($transactions)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-clipboard-list text-4xl text-gray-300 mb-2"></i>
                                    <p>No transactions found matching your criteria.</p>
                                </div>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach($transactions as $tx): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?php echo date('M j, Y h:i A', strtotime($tx['transaction_date'])); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900"><?php echo htmlspecialchars($tx['item_name']); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo htmlspecialchars($tx['item_sku']); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if($tx['type'] == 'IN'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                            <i class="fas fa-arrow-down mr-1"></i> IN
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                            <i class="fas fa-arrow-up mr-1"></i> OUT
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-right <?php echo $tx['type'] == 'IN' ? 'text-green-600' : 'text-red-600'; ?>">
                                    <?php echo $tx['type'] == 'IN' ? '+' : '-'; ?><?php echo htmlspecialchars($tx['quantity']); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 truncate max-w-xs" title="<?php echo htmlspecialchars($tx['reference_note']); ?>">
                                    <?php echo htmlspecialchars($tx['reference_note'] ?: '<span class="text-gray-400 italic">None</span>'); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <div class="flex items-center">
                                        <i class="fas fa-user-circle text-gray-400 mr-2"></i>
                                        <?php echo htmlspecialchars($tx['user_name']); ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if($total_pages > 1): ?>
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-between">
                <p class="text-sm text-gray-500">
                    Showing <span class="font-medium"><?php echo $offset + 1; ?></span> to <span class="font-medium"><?php echo min($offset + $limit, $total_records); ?></span> of <span class="font-medium"><?php echo $total_records; ?></span> results
                </p>
                <div class="flex space-x-1">
                    <?php if($page > 1): ?>
                        <a href="?page=<?php echo $page-1; ?>&type=<?php echo urlencode($type_filter); ?>&search=<?php echo urlencode($searchQuery); ?>" class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-600 hover:bg-white bg-gray-50">&laquo; Prev</a>
                    <?php endif; ?>
                    
                    <?php for($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                        <a href="?page=<?php echo $i; ?>&type=<?php echo urlencode($type_filter); ?>&search=<?php echo urlencode($searchQuery); ?>" class="px-3 py-1 border <?php echo $i == $page ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-gray-300 bg-gray-50 text-gray-600 hover:bg-white'; ?> rounded text-sm">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>

                    <?php if($page < $total_pages): ?>
                        <a href="?page=<?php echo $page+1; ?>&type=<?php echo urlencode($type_filter); ?>&search=<?php echo urlencode($searchQuery); ?>" class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-600 hover:bg-white bg-gray-50">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php require_once 'includes/footer.php'; ?>

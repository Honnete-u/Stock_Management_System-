<?php
// index.php
require_once 'includes/header.php';
require_once 'config/db.php';

// Fetch summary metrics
// 1. Total Items
$stmt = $pdo->query("SELECT COUNT(*) as total FROM items");
$total_items = $stmt->fetch()['total'];

// 2. Low Stock Alerts
$stmt = $pdo->query("SELECT COUNT(*) as alerts FROM items WHERE quantity <= min_quantity");
$low_stock_alerts = $stmt->fetch()['alerts'];

// 3. Total Categories
$stmt = $pdo->query("SELECT COUNT(*) as total FROM categories");
$total_categories = $stmt->fetch()['total'];

// 4. Recent Transactions
$stmt = $pdo->query("
    SELECT t.*, i.name as item_name, u.username as user_name 
    FROM transactions t
    JOIN items i ON t.item_id = i.id
    JOIN users u ON t.user_id = u.id
    ORDER BY t.transaction_date DESC
    LIMIT 5
");
$recent_transactions = $stmt->fetchAll();
?>

<?php require_once 'includes/sidebar.php'; ?>

<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-hidden">
    <!-- Top Header -->
    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 z-10">
        <h2 class="text-xl font-semibold text-gray-800">Dashboard Base</h2>
        <div class="flex items-center text-sm text-gray-500">
            <i class="far fa-calendar-alt mr-2"></i>
            <?php echo date('l, F j, Y'); ?>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
        
        <!-- Welcome Banner -->
        <div class="bg-indigo-600 rounded-xl shadow-lg p-6 mb-6 text-white flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold mb-1">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                <p class="text-indigo-200">Here's what's happening in your stock management system today.</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-chart-line text-6xl text-white opacity-20"></i>
            </div>
        </div>

        <!-- Metric Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Card 1 -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center hover:shadow-md transition-shadow">
                <div class="rounded-full bg-blue-100 p-4 mr-4">
                    <i class="fas fa-boxes text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium tracking-wide">TOTAL ITEMS</p>
                    <h3 class="text-3xl font-bold text-gray-800"><?php echo number_format($total_items); ?></h3>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center hover:shadow-md transition-shadow">
                <div class="rounded-full <?php echo $low_stock_alerts > 0 ? 'bg-red-100' : 'bg-green-100'; ?> p-4 mr-4">
                    <i class="fas fa-exclamation-triangle <?php echo $low_stock_alerts > 0 ? 'text-red-600' : 'text-green-600'; ?> text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium tracking-wide">LOW STOCK ALERTS</p>
                    <h3 class="text-3xl font-bold <?php echo $low_stock_alerts > 0 ? 'text-red-600' : 'text-gray-800'; ?>"><?php echo number_format($low_stock_alerts); ?></h3>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 flex items-center hover:shadow-md transition-shadow">
                <div class="rounded-full bg-purple-100 p-4 mr-4">
                    <i class="fas fa-tags text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium tracking-wide">CATEGORIES</p>
                    <h3 class="text-3xl font-bold text-gray-800"><?php echo number_format($total_categories); ?></h3>
                </div>
            </div>
        </div>

        <!-- Recent Transactions Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Recent Transactions</h3>
                <a href="history.php" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">View All &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-semibold">
                        <tr>
                            <th class="px-6 py-3 tracking-wider">Date</th>
                            <th class="px-6 py-3 tracking-wider">Item</th>
                            <th class="px-6 py-3 tracking-wider">Type</th>
                            <th class="px-6 py-3 tracking-wider text-right">Quantity</th>
                            <th class="px-6 py-3 tracking-wider">Note</th>
                            <th class="px-6 py-3 tracking-wider">User</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if(empty($recent_transactions)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-inbox text-4xl text-gray-300 mb-2"></i>
                                    <p>No recent transactions found.</p>
                                </div>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach($recent_transactions as $tx): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?php echo date('M j, Y h:i A', strtotime($tx['transaction_date'])); ?>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900 border-l border-transparent">
                                    <?php echo htmlspecialchars($tx['item_name']); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if($tx['type'] == 'IN'): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Stock In
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Issued Out
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-right <?php echo $tx['type'] == 'IN' ? 'text-green-600' : 'text-red-600'; ?>">
                                    <?php echo $tx['type'] == 'IN' ? '+' : '-'; ?><?php echo htmlspecialchars($tx['quantity']); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 truncate max-w-xs" title="<?php echo htmlspecialchars($tx['reference_note']); ?>">
                                    <?php echo htmlspecialchars($tx['reference_note'] ?: '-'); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <div class="flex items-center">
                                        <div class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-bold mr-2">
                                            <?php echo strtoupper(substr($tx['user_name'], 0, 1)); ?>
                                        </div>
                                        <?php echo htmlspecialchars($tx['user_name']); ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<?php require_once 'includes/footer.php'; ?>

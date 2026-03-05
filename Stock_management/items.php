<?php
// items.php
require_once 'includes/header.php';
require_once 'config/db.php';

$message = '';
$messageType = '';

// Fetch all categories for the dropdowns
$stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll();

// Handle POST Requests (Add, Edit, Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $category_id = $_POST['category_id'];
        $name = trim($_POST['name']);
        $sku = trim($_POST['sku']);
        $min_quantity = (int)$_POST['min_quantity'];
        
        if (!empty($name) && !empty($category_id)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO items (category_id, name, sku, min_quantity) VALUES (?, ?, ?, ?)");
                $stmt->execute([$category_id, $name, empty($sku) ? null : $sku, $min_quantity]);
                $message = "Item added successfully.";
                $messageType = "success";
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) { 
                    $message = "SKU must be unique.";
                } else {
                    $message = "Error adding item: " . $e->getMessage();
                }
                $messageType = "error";
            }
        } else {
            $message = "Item name and Category are required.";
            $messageType = "error";
        }
    } elseif ($action === 'edit') {
        $id = $_POST['id'];
        $category_id = $_POST['category_id'];
        $name = trim($_POST['name']);
        $sku = trim($_POST['sku']);
        $min_quantity = (int)$_POST['min_quantity'];
        
        if (!empty($name) && !empty($category_id)) {
            try {
                $stmt = $pdo->prepare("UPDATE items SET category_id = ?, name = ?, sku = ?, min_quantity = ? WHERE id = ?");
                $stmt->execute([$category_id, $name, empty($sku) ? null : $sku, $min_quantity, $id]);
                $message = "Item updated successfully.";
                $messageType = "success";
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) { 
                    $message = "SKU must be unique.";
                } else {
                    $message = "Error updating item.";
                }
                $messageType = "error";
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'];
        try {
            // First check if it has quantity
            $stmt = $pdo->prepare("SELECT quantity FROM items WHERE id = ?");
            $stmt->execute([$id]);
            $item = $stmt->fetch();
            
            if ($item['quantity'] > 0) {
                $message = "Cannot delete item. It currently has stock in inventory. Please remove stock first.";
                $messageType = "error";
            } else {
                $stmt = $pdo->prepare("DELETE FROM items WHERE id = ?");
                $stmt->execute([$id]);
                $message = "Item deleted successfully.";
                $messageType = "success";
            }
        } catch (PDOException $e) {
            $message = "Cannot delete item. It has transaction history.";
            $messageType = "error";
        }
    }
}

// Fetch all items with category names
$query = "
    SELECT i.*, c.name as category_name 
    FROM items i
    JOIN categories c ON i.category_id = c.id
    ORDER BY i.name ASC
";
$stmt = $pdo->query($query);
$items = $stmt->fetchAll();

require_once 'includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden bg-gray-50">
    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 z-10">
        <h2 class="text-xl font-semibold text-gray-800">Inventory Items</h2>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto p-6 relative">
        <?php if($message): ?>
            <div class="mb-6 px-4 py-3 rounded-md shadow-sm border <?php echo $messageType === 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700'; ?>">
                <div class="flex items-center">
                    <i class="fas <?php echo $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> mr-3 text-lg"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">All Items</h3>
            <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded shadow-sm transition-colors flex items-center">
                <i class="fas fa-plus mr-2"></i> Add New Item
            </button>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4 tracking-wider">SKU</th>
                        <th class="px-6 py-4 tracking-wider">Item Name</th>
                        <th class="px-6 py-4 tracking-wider">Category</th>
                        <th class="px-6 py-4 tracking-wider text-right">In Stock</th>
                        <th class="px-6 py-4 tracking-wider text-right">Min Qty</th>
                        <th class="px-6 py-4 tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if(empty($items)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            No items found. Click 'Add New Item' to create one.
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach($items as $item): 
                            $isLowStock = $item['quantity'] <= $item['min_quantity'];
                        ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm font-mono text-gray-500">
                                <?php echo htmlspecialchars($item['sku'] ?: 'N/A'); ?>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-gray-900">
                                    <?php echo htmlspecialchars($item['name']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    <?php echo htmlspecialchars($item['category_name']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-bold <?php echo $isLowStock ? 'text-red-600' : 'text-green-600'; ?>">
                                    <?php echo number_format($item['quantity']); ?>
                                    <?php if($isLowStock): ?>
                                        <i class="fas fa-exclamation-triangle ml-1" title="Low Stock!"></i>
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-gray-500 text-sm">
                                <?php echo number_format($item['min_quantity']); ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <!-- Edit Button -->
                                <button onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)" class="text-indigo-600 hover:text-indigo-900 mx-1 bg-indigo-50 p-2 rounded-full transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <!-- Delete Form -->
                                <form method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" class="text-red-500 hover:text-red-700 mx-1 bg-red-50 p-2 rounded-full transition-colors" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- Add Item Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center backdrop-blur-sm transition-opacity">
    <div class="relative mx-auto p-5 border w-full max-w-md shadow-lg rounded-xl bg-white">
        <div class="absolute top-0 right-0 pt-4 pr-4">
            <button onclick="document.getElementById('addModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="mt-3 text-center">
            <h3 class="text-2xl leading-6 font-bold text-gray-900 mb-6 flex items-center justify-center">
                <i class="fas fa-box-open text-indigo-500 mr-2 text-xl"></i> Add Item
            </h3>
            <form method="POST" action="items.php" class="text-left mt-4 text-gray-700">
                <input type="hidden" name="action" value="add">
                
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2" for="name">Item Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" required class="shadow appearance-none border rounded w-full py-2 px-3 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" placeholder="e.g., Whiteboard Markers">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2" for="category_id">Category <span class="text-red-500">*</span></label>
                    <select name="category_id" id="category_id" required class="shadow appearance-none border rounded w-full py-2 px-3 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                        <option value="">Select a category</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-bold mb-2" for="sku">SKU Code</label>
                        <input type="text" name="sku" id="sku" class="shadow appearance-none border rounded w-full py-2 px-3 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" placeholder="Optional">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2" for="min_quantity">Min. Qty Alert</label>
                        <input type="number" name="min_quantity" id="min_quantity" min="0" value="5" required class="shadow appearance-none border rounded w-full py-2 px-3 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                    </div>
                </div>
                
                <div class="items-center px-4 py-3 sm:flex sm:flex-row-reverse -mx-4 -mb-4 bg-gray-50 rounded-b-xl border-t mt-6">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Save Item
                    </button>
                    <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Item Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center backdrop-blur-sm transition-opacity">
    <div class="relative mx-auto p-5 border w-full max-w-md shadow-lg rounded-xl bg-white">
        <div class="absolute top-0 right-0 pt-4 pr-4">
            <button onclick="document.getElementById('editModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="mt-3 text-center">
            <h3 class="text-2xl leading-6 font-bold text-gray-900 mb-6 flex items-center justify-center">
                <i class="fas fa-edit text-indigo-500 mr-2 text-xl"></i> Edit Item
            </h3>
            <form method="POST" action="items.php" class="text-left mt-4 text-gray-700">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2" for="edit_name">Item Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="edit_name" required class="shadow appearance-none border rounded w-full py-2 px-3 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2" for="edit_category_id">Category <span class="text-red-500">*</span></label>
                    <select name="category_id" id="edit_category_id" required class="shadow appearance-none border rounded w-full py-2 px-3 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                        <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-bold mb-2" for="edit_sku">SKU Code</label>
                        <input type="text" name="sku" id="edit_sku" class="shadow appearance-none border rounded w-full py-2 px-3 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2" for="edit_min_quantity">Min. Qty Alert</label>
                        <input type="number" name="min_quantity" id="edit_min_quantity" min="0" required class="shadow appearance-none border rounded w-full py-2 px-3 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                    </div>
                </div>
                
                <div class="items-center px-4 py-3 sm:flex sm:flex-row-reverse -mx-4 -mb-4 bg-gray-50 rounded-b-xl border-t mt-6">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Update
                    </button>
                    <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openEditModal(item) {
        document.getElementById('edit_id').value = item.id;
        document.getElementById('edit_name').value = item.name;
        document.getElementById('edit_category_id').value = item.category_id;
        document.getElementById('edit_sku').value = item.sku;
        document.getElementById('edit_min_quantity').value = item.min_quantity;
        document.getElementById('editModal').classList.remove('hidden');
    }
</script>

<?php require_once 'includes/footer.php'; ?>

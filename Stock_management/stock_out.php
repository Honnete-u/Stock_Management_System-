<?php
// stock_out.php
require_once 'includes/header.php';
require_once 'config/db.php';

$message = '';
$messageType = '';

// Handle POST Request for Stock Out
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = $_POST['item_id'];
    $quantity = (int)$_POST['quantity'];
    $reference_note = trim($_POST['reference_note']);
    $user_id = $_SESSION['user_id'];
    
    if (!empty($item_id) && $quantity > 0) {
        try {
            $pdo->beginTransaction();
            
            // First check if enough quantity exists
            $stmt = $pdo->prepare("SELECT quantity, name FROM items WHERE id = ? FOR UPDATE");
            $stmt->execute([$item_id]);
            $item = $stmt->fetch();
            
            if ($item['quantity'] < $quantity) {
                // Not enough stock
                $pdo->rollBack();
                $message = "Error: Not enough stock available for '{$item['name']}'. Current stock is {$item['quantity']}.";
                $messageType = "error";
            } else {
                // 1. Insert transaction record
                $stmt = $pdo->prepare("INSERT INTO transactions (item_id, user_id, type, quantity, reference_note) VALUES (?, ?, 'OUT', ?, ?)");
                $stmt->execute([$item_id, $user_id, $quantity, $reference_note]);
                
                // 2. Update item quantity
                $stmt = $pdo->prepare("UPDATE items SET quantity = quantity - ? WHERE id = ?");
                $stmt->execute([$quantity, $item_id]);
                
                $pdo->commit();
                $message = "Stock issued successfully.";
                $messageType = "success";
            }
        } catch (PDOException $e) {
            $pdo->rollBack();
            $message = "Error issuing stock: " . $e->getMessage();
            $messageType = "error";
        }
    } else {
        $message = "Please select an item and enter a valid quantity.";
        $messageType = "error";
    }
}

// Fetch items for the dropdown (only items with stock > 0)
$stmt = $pdo->query("SELECT id, name, sku, quantity FROM items WHERE quantity > 0 ORDER BY name ASC");
$items = $stmt->fetchAll();

require_once 'includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden bg-gray-50">
    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 z-10">
        <h2 class="text-xl font-semibold text-gray-800">Issue Stock (Stock Out)</h2>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
        
        <div class="max-w-3xl mx-auto">
            <?php if($message): ?>
                <div class="mb-6 px-4 py-3 rounded-md shadow-sm border <?php echo $messageType === 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700'; ?>">
                    <div class="flex items-center">
                        <i class="fas <?php echo $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> mr-3 text-lg"></i>
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-red-50">
                    <div class="flex items-center">
                        <div class="bg-red-100 p-3 rounded-full text-red-600 mr-4">
                            <i class="fas fa-arrow-up text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Issue Items from Inventory</h3>
                            <p class="text-sm text-gray-500">Record items given to staff, departments, or students.</p>
                        </div>
                    </div>
                </div>
                
                <form method="POST" action="" class="p-6">
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2" for="item_id">Select Item <span class="text-red-500">*</span></label>
                        <select name="item_id" id="item_id" required class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-white">
                            <option value="">-- Choose an available item --</option>
                            <?php foreach($items as $item): ?>
                                <option value="<?php echo $item['id']; ?>">
                                    <?php echo htmlspecialchars($item['name']); ?> 
                                    (Available: <?php echo $item['quantity']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-xs text-gray-500 mt-2"><i class="fas fa-info-circle"></i> Only items currently in stock are shown here.</p>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2" for="quantity">Quantity to Issue <span class="text-red-500">*</span></label>
                        <input type="number" name="quantity" id="quantity" min="1" required class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="e.g., 5">
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-2" for="reference_note">Issued To / Note <span class="text-red-500">*</span></label>
                        <input type="text" name="reference_note" id="reference_note" required class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="e.g., Mr. Smith (Science Dept.)">
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg shadow transition-colors flex items-center">
                            <i class="fas fa-minus-circle mr-2"></i> Issue Stock
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<?php require_once 'includes/footer.php'; ?>

<?php
// stock_in.php
require_once 'includes/header.php';
require_once 'config/db.php';

$message = '';
$messageType = '';

// Handle POST Request for Stock In
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = $_POST['item_id'];
    $quantity = (int)$_POST['quantity'];
    $reference_note = trim($_POST['reference_note']);
    $user_id = $_SESSION['user_id'];
    
    if (!empty($item_id) && $quantity > 0) {
        try {
            $pdo->beginTransaction();
            
            // 1. Insert transaction record
            $stmt = $pdo->prepare("INSERT INTO transactions (item_id, user_id, type, quantity, reference_note) VALUES (?, ?, 'IN', ?, ?)");
            $stmt->execute([$item_id, $user_id, $quantity, $reference_note]);
            
            // 2. Update item quantity
            $stmt = $pdo->prepare("UPDATE items SET quantity = quantity + ? WHERE id = ?");
            $stmt->execute([$quantity, $item_id]);
            
            $pdo->commit();
            $message = "Stock added successfully.";
            $messageType = "success";
        } catch (PDOException $e) {
            $pdo->rollBack();
            $message = "Error adding stock: " . $e->getMessage();
            $messageType = "error";
        }
    } else {
        $message = "Please select an item and enter a valid quantity.";
        $messageType = "error";
    }
}

// Fetch items for the dropdown
$stmt = $pdo->query("SELECT id, name, sku, quantity FROM items ORDER BY name ASC");
$items = $stmt->fetchAll();

require_once 'includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden bg-gray-50">
    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 z-10">
        <h2 class="text-xl font-semibold text-gray-800">Receive Stock (Stock In)</h2>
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
                <div class="p-6 border-b border-gray-100 bg-green-50">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-3 rounded-full text-green-600 mr-4">
                            <i class="fas fa-arrow-down text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Add Stock to Inventory</h3>
                            <p class="text-sm text-gray-500">Record incoming deliveries or restocked items.</p>
                        </div>
                    </div>
                </div>
                
                <form method="POST" action="" class="p-6">
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2" for="item_id">Select Item <span class="text-red-500">*</span></label>
                        <select name="item_id" id="item_id" required class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                            <option value="">-- Choose an item --</option>
                            <?php foreach($items as $item): ?>
                                <option value="<?php echo $item['id']; ?>">
                                    <?php echo htmlspecialchars($item['name']); ?> 
                                    (Current: <?php echo $item['quantity']; ?>) 
                                    <?php echo $item['sku'] ? '['.$item['sku'].']' : ''; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2" for="quantity">Quantity Received <span class="text-red-500">*</span></label>
                        <input type="number" name="quantity" id="quantity" min="1" required class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="e.g., 50">
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-2" for="reference_note">Reference / Supplier Note</label>
                        <input type="text" name="reference_note" id="reference_note" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="e.g., PO-2023-001 or Supplier Name">
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow transition-colors flex items-center">
                            <i class="fas fa-plus-circle mr-2"></i> Record Stock In
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<?php require_once 'includes/footer.php'; ?>

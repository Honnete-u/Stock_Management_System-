<?php
// categories.php
require_once 'includes/header.php';
require_once 'config/db.php';

$message = '';
$messageType = ''; // 'success' or 'error'

// Handle POST Requests (Add, Edit, Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        
        if (!empty($name)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
                $stmt->execute([$name, $description]);
                $message = "Category added successfully.";
                $messageType = "success";
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) { // Integrity constraint violation
                    $message = "Category name already exists.";
                } else {
                    $message = "Error adding category: " . $e->getMessage();
                }
                $messageType = "error";
            }
        } else {
            $message = "Category name is required.";
            $messageType = "error";
        }
    } elseif ($action === 'edit') {
        $id = $_POST['id'];
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        
        if (!empty($name)) {
            try {
                $stmt = $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
                $stmt->execute([$name, $description, $id]);
                $message = "Category updated successfully.";
                $messageType = "success";
            } catch (PDOException $e) {
                $message = "Error updating category.";
                $messageType = "error";
            }
        }
    } elseif ($action === 'delete') {
        $id = $_POST['id'];
        try {
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$id]);
            $message = "Category deleted successfully.";
            $messageType = "success";
        } catch (PDOException $e) {
            $message = "Cannot delete category. It may have items associated with it.";
            $messageType = "error";
        }
    }
}

// Fetch all categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll();

require_once 'includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden bg-gray-50">
    <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 z-10">
        <h2 class="text-xl font-semibold text-gray-800">Categories Management</h2>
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
            <h3 class="text-xl font-bold text-gray-800">All Categories</h3>
            <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded shadow-sm transition-colors flex items-center">
                <i class="fas fa-plus mr-2"></i> Add New Category
            </button>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4 tracking-wider">Name</th>
                        <th class="px-6 py-4 tracking-wider">Description</th>
                        <th class="px-6 py-4 tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if(empty($categories)): ?>
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                            No categories found. Click 'Add New Category' to create one.
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach($categories as $cat): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-medium text-gray-900 border-l-4 border-indigo-500 pl-2">
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600 truncate max-w-sm">
                                <?php echo htmlspecialchars($cat['description']); ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <!-- Edit Button -->
                                <button onclick="openEditModal(<?php echo htmlspecialchars(json_encode($cat)); ?>)" class="text-indigo-600 hover:text-indigo-900 mx-2 bg-indigo-50 p-2 rounded-full transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <!-- Delete Form -->
                                <form method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                                    <button type="submit" class="text-red-500 hover:text-red-700 mx-2 bg-red-50 p-2 rounded-full transition-colors" title="Delete">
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

<!-- Add Category Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center backdrop-blur-sm transition-opacity">
    <div class="relative mx-auto p-5 border w-96 shadow-lg rounded-xl bg-white">
        <div class="absolute top-0 right-0 pt-4 pr-4">
            <button onclick="document.getElementById('addModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="mt-3 text-center">
            <h3 class="text-2xl leading-6 font-bold text-gray-900 mb-6 flex items-center justify-center">
                <i class="fas fa-folder-plus text-indigo-500 mr-2 text-xl"></i> Add Category
            </h3>
            <form method="POST" action="categories.php" class="text-left mt-4 user-form text-gray-700">
                <input type="hidden" name="action" value="add">
                
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2" for="name">Category Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" required class="shadow appearance-none border rounded w-full py-2 px-3 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" placeholder="e.g., Electronics">
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-bold mb-2" for="description">Description (Optional)</label>
                    <textarea name="description" id="description" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" placeholder="Brief description..."></textarea>
                </div>
                
                <div class="items-center px-4 py-3 sm:flex sm:flex-row-reverse -mx-4 -mb-4 bg-gray-50 rounded-b-xl border-t mt-6">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Save Category
                    </button>
                    <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex items-center justify-center backdrop-blur-sm transition-opacity">
    <div class="relative mx-auto p-5 border w-96 shadow-lg rounded-xl bg-white">
        <div class="absolute top-0 right-0 pt-4 pr-4">
            <button onclick="document.getElementById('editModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="mt-3 text-center">
            <h3 class="text-2xl leading-6 font-bold text-gray-900 mb-6 flex items-center justify-center">
                <i class="fas fa-edit text-indigo-500 mr-2 text-xl"></i> Edit Category
            </h3>
            <form method="POST" action="categories.php" class="text-left mt-4 text-gray-700">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="mb-4">
                    <label class="block text-sm font-bold mb-2" for="edit_name">Category Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="edit_name" required class="shadow appearance-none border rounded w-full py-2 px-3 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-bold mb-2" for="edit_description">Description (Optional)</label>
                    <textarea name="description" id="edit_description" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"></textarea>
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
    function openEditModal(category) {
        document.getElementById('edit_id').value = category.id;
        document.getElementById('edit_name').value = category.name;
        document.getElementById('edit_description').value = category.description;
        document.getElementById('editModal').classList.remove('hidden');
    }
</script>

<?php require_once 'includes/footer.php'; ?>

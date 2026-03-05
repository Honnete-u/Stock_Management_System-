<?php 
// includes/sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="w-64 bg-indigo-900 text-white flex flex-col transition-all duration-300">
    <div class="p-6 border-b border-indigo-800 flex items-center justify-center">
        <i class="fas fa-school text-3xl mr-3 text-indigo-300"></i>
        <h1 class="text-xl font-bold tracking-wider">School<br>StockSys</h1>
    </div>
    
    <div class="px-4 py-6 flex-1 overflow-y-auto">
        <p class="text-xs font-semibold text-indigo-400 uppercase tracking-wider mb-4">Menu</p>
        <nav class="space-y-2">
            <a href="index.php" class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'index.php' ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white'; ?>">
                <i class="fas fa-tachometer-alt w-5 mr-3"></i> Dashboard
            </a>
            <a href="categories.php" class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'categories.php' ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white'; ?>">
                <i class="fas fa-tags w-5 mr-3"></i> Categories
            </a>
            <a href="items.php" class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'items.php' ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white'; ?>">
                <i class="fas fa-boxes w-5 mr-3"></i> Inventory Items
            </a>
            
            <p class="text-xs font-semibold text-indigo-400 uppercase tracking-wider mt-8 mb-4">Stock Movement</p>
            <a href="stock_in.php" class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'stock_in.php' ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white'; ?>">
                <i class="fas fa-arrow-down w-5 mr-3 text-green-400"></i> Stock In
            </a>
            <a href="stock_out.php" class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'stock_out.php' ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white'; ?>">
                <i class="fas fa-arrow-up w-5 mr-3 text-red-400"></i> Stock Out / Issue
            </a>
            <a href="history.php" class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_page == 'history.php' ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white'; ?>">
                <i class="fas fa-history w-5 mr-3 text-blue-300"></i> History
            </a>
        </nav>
    </div>
    
    <div class="p-4 border-t border-indigo-800">
        <div class="flex items-center justify-between px-4 py-2">
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center mr-3">
                    <i class="fas fa-user text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-medium"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                    <p class="text-xs text-indigo-300 capitalize"><?php echo htmlspecialchars($_SESSION['role']); ?></p>
                </div>
            </div>
            <a href="logout.php" class="text-indigo-300 hover:text-red-400 transition-colors" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</aside>

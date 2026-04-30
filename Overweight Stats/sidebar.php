<div class="w-64 bg-blue-900 text-white min-h-screen p-6 shadow-xl">
    <div class="mb-10 text-center">
        <h1 class="font-muol text-lg leading-relaxed">MPWT System</h1>
        <p class="text-xs text-blue-300">Management Dashboard</p>
    </div>
    
    <nav class="space-y-2">
        <?php $page = basename($_SERVER['PHP_SELF']); ?>
        
        <a href="dashboard.php" class="flex items-center p-3 rounded-xl transition <?= ($page == 'dashboard.php') ? 'bg-blue-700 shadow-inner' : 'hover:bg-blue-800' ?>">
            <i class="fas fa-home w-8"></i> ទំព័រដើម
        </a>
        <a href="view_data.php" class="flex items-center p-3 rounded-xl transition <?= ($page == 'view_data.php' || $page == 'edit_data.php') ? 'bg-blue-700 shadow-inner' : 'hover:bg-blue-800' ?>">
            <i class="fas fa-list w-8"></i> បញ្ជីស្ថិតិ
        </a>
        <a href="insert_data.php" class="flex items-center p-3 rounded-xl transition <?= ($page == 'insert_data.php') ? 'bg-blue-700 shadow-inner' : 'hover:bg-blue-800' ?>">
            <i class="fas fa-plus-circle w-8"></i> បញ្ចូលថ្មី
        </a>
        <a href="logout.php" class="flex items-center p-3 rounded-xl hover:bg-red-600 transition mt-20 text-red-200">
            <i class="fas fa-sign-out-alt w-8"></i> ចាកចេញ
        </a>
    </nav>
</div>
<header class="drop-shadow-[1px_0px_1px] bg-white sticky top-0 border border-white w-full h-16">
    <div class="px-6 py-3 flex justify-between items-center">
        <div class="text-primary">
            <a class="no-underline text-primary text-2xl font-bold" href="dashboard.php">UCA Connect</a>
        </div>
        <div class="relative">
            <button id="profile-menu-button" type="button" class="w-[41.5px] h-[41.5px] rounded-full overflow-hidden border-2 border-[#228cef] cursor-pointer">
                <img id="user-profile" src="../uploads/profiles/admin.jpg" alt="user-profile" class="w-full h-full object-cover">
            </button>

            <div id="profile-dropdown-menu" class="hidden absolute right-0 mt-3 w-56 rounded-md bg-gray-800 shadow-lg z-50 py-1">
                <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white">Account settings</a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white">Support</a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white">License</a>
                <form action="#" method="POST">
                    <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-gray-300 hover:bg-white/10 hover:text-white">Sign out</button>
                </form>
            </div>
        </div>
    </div>
</header>

<script>
    const btn = document.getElementById("profile-menu-button");
    const menu = document.getElementById("profile-dropdown-menu");

    if (btn && menu) {
        btn.addEventListener("click", (e) => {
            e.stopPropagation();
            menu.classList.toggle("hidden");
        });

        document.addEventListener("click", (e) => {
            if (!menu.contains(e.target) && !btn.contains(e.target)) menu.classList.add("hidden");
        });
    }
</script>


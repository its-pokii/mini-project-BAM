<?php 
require_once "../includes/head.php";
?>

<div class="flex">
    <?php
    require_once "../includes/sidebar.php";
    ?>
    <div class="w-full">
        <?php require_once "../includes/headers/header.php";?>
        <div class="m-12">
            <div>
                <h2 class="text-3xl font-bold">Admin Dashboard</h2>
            </div>
            <div class="mt-7">
                <div>
                    <h3 class="text-2xl mb-2 font-medium text-gray-800">Overview Statistics</h3>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 p-4">
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm transition-all hover:shadow-md">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Users</p>
                            <h2 class="text-3xl font-bold text-gray-900 mt-2" id="total-users">0</h2>
                        </div>
                        <div class="p-3 bg-blue-50 rounded-lg">
                            <i class="text-primary text-xl fa-solid fa-users"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span id="user-trend-text"  class="text-gray-400 ml-2"></span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm transition-all hover:shadow-md">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Alumni Pending</p>
                            <h2 class="text-3xl font-bold text-gray-900 mt-2" id="alumni-pending">0</h2>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <i class="text-primary text-xl fa-solid fa-clipboard-check" ></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-blue-500 font-semibold" id="new-requests-count">0</span>
                        <span class="text-gray-400 ml-2">new requests this week</span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm transition-all hover:shadow-md">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Stories Pending</p>
                            <h2 class="text-3xl font-bold text-gray-900 mt-2" id="stories-pending">0</h2>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <i class="text-primary text-xl fa-solid fa-heart-circle-check"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-blue-500 font-semibold" id="new-stories-count">0</span>
                        <span class="text-gray-400 ml-2">submitted today</span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm transition-all hover:shadow-md">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Active Connections</p>
                            <h2 class="text-3xl font-bold text-gray-900 mt-2" id="active-users">0</h2>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <i class="text-primary text-xl fa-solid fa-user-check"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-green-500 font-semibold">+250</span>
                        <span class="text-gray-400 ml-2">this quarter</span>
                    </div>
                </div>
            </div>
            <div class="mt-8 px-4 pb-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm flex flex-col overflow-hidden">
                        <div class="p-6 border-b border-gray-100">
                            <h3 class="font-bold text-gray-800 text-lg">Pending Alumni Approvals</h3>
                            <p class="text-sm text-gray-500">Recent alumni registrations awaiting your review.</p>
                        </div>
                        
                        <div class="overflow-x-auto custom-scrollbar">
                            <table class="w-full text-left border-collapse min-w-[700px]">
                                <thead class="bg-gray-50 text-gray-400 text-[11px] uppercase tracking-wider">
                                    <tr>
                                        <th class="px-6 py-4 font-semibold">Name</th>
                                        <th class="px-6 py-4 font-semibold">Email</th>
                                        <th class="px-6 py-4 font-semibold">Details</th>
                                        <th class="px-6 py-4 font-semibold">Submitted</th>
                                        <th class="px-6 py-4 font-semibold text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="alumni-table-body" class="text-sm text-gray-600 divide-y divide-gray-100">
                                    </tbody>
                            </table>
                        </div>
                        <div class="p-4 bg-gray-50/50 border-t border-gray-100 text-center">
                            <a href="alumni-approvals.php" class="text-gray-500 text-sm font-medium hover:text-primary transition-colors">
                                View All Pending Alumni <i class="fa-solid fa-arrow-up-right-from-square ml-1 text-xs"></i>
                            </a>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm flex flex-col overflow-hidden">
                        <div class="p-6 border-b border-gray-100">
                            <h3 class="font-bold text-gray-800 text-lg">Pending Story Approvals</h3>
                            <p class="text-sm text-gray-500">Alumni stories awaiting publication approval.</p>
                        </div>
                        
                        <div class="overflow-x-auto custom-scrollbar">
                            <table class="w-full text-left border-collapse min-w-[600px]">
                                <thead class="bg-gray-50 text-gray-400 text-[11px] uppercase tracking-wider">
                                    <tr>
                                        <th class="px-6 py-4 font-semibold">Story Title</th>
                                        <th class="px-6 py-3 font-semibold">Author</th>
                                        <th class="px-6 py-4 font-semibold">Submitted</th>
                                        <th class="px-6 py-4 font-semibold text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="stories-table-body" class="text-sm text-gray-600 divide-y divide-gray-100">
                                    </tbody>
                            </table>
                        </div>
                        <div class="p-4 bg-gray-50/50 border-t border-gray-100 text-center">
                            <a href="story-approvals.php" class="text-gray-500 text-sm font-medium hover:text-primary transition-colors">
                                View All Pending Stories <i class="fa-solid fa-arrow-up-right-from-square ml-1 text-xs"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<script>
    // Run everything when the page is ready
    document.addEventListener('DOMContentLoaded', () => {
        refreshDashboard();
    });

    async function refreshDashboard() {
        await loadStats();
        await loadDashboardTables();
    }

    // --- PART 1: OVERVIEW STATS ---
    async function loadStats() {
        try {
            const res = await fetch("api/get-stats.php");
            const data = await res.json();

            // Update the big numbers
            document.getElementById('total-users').innerText = data.total_users ?? 0;
            document.getElementById('alumni-pending').innerText = data.alumni_pending ?? 0;
            document.getElementById('stories-pending').innerText = data.stories_pending ?? 0;
            document.getElementById('active-users').innerText = data.active_users ?? 0;

            // Update the trends/small text
            document.getElementById('user-trend-text').innerText = `${data.user_trend} from last month`;
            document.getElementById('new-requests-count').innerText = data.new_alumni_week;
            document.getElementById('new-stories-count').innerText = data.stories_today;
        } catch (err) { console.error("Stats Error:", err); }
    }

    // --- PART 2: PENDING TABLES ---
    async function loadDashboardTables() {
        try {
            // ALUMNI TABLE
            const alumniRes = await fetch("api/get-pending-alumni.php");
            const alumni = await alumniRes.json();
            const aBody = document.getElementById('alumni-table-body');
            
            aBody.innerHTML = alumni.length ? alumni.map(user => `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-semibold text-gray-900">${user.name}</td>
                    <td class="px-6 py-4 text-gray-500 text-xs">${user.email}</td>
                    <td class="px-6 py-4 text-xs">
                        <div class="font-bold text-gray-700">${user.major}</div>
                        <div class="text-gray-400">${user.graduation_year}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-400 text-xs">${new Date(user.created_at).toLocaleDateString()}</td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2 justify-center">
                            <button onclick="handleAlumni(${user.id}, 'approve')" class="bg-primary text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:shadow-md">Accept</button>
                            <button onclick="handleAlumni(${user.id}, 'reject')" class="bg-red-50 text-red-500 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-red-100">Reject</button>
                        </div>
                    </td>
                </tr>
            `).join('') : '<tr><td colspan="5" class="p-10 text-center text-gray-400">All caught up!</td></tr>';

            // STORIES TABLE
            const storiesRes = await fetch("api/get-pending-stories.php");
            const stories = await storiesRes.json();
            const sBody = document.getElementById('stories-table-body');

            sBody.innerHTML = stories.length ? stories.map(story => `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-semibold text-gray-900 leading-tight">${story.title}</td>
                    <td class="px-6 py-4 text-gray-500">${story.author_name}</td>
                    <td class="px-6 py-4 text-gray-400 text-xs">${new Date(story.created_at).toLocaleDateString()}</td>
                    <td class="px-6 py-4 text-center">
                        <button onclick="reviewStory(${story.id})" class="bg-primary text-white px-4 py-1.5 rounded-lg text-xs font-bold hover:shadow-md">Review Story</button>
                    </td>
                </tr>
            `).join('') : '<tr><td colspan="4" class="p-10 text-center text-gray-400">No new stories.</td></tr>';

        } catch (err) { console.error("Table Error:", err); }
    }

    // --- PART 3: ACTIONS ---
    async function handleAlumni(id, action) {
        if (!confirm(`Are you sure you want to ${action} this user?`)) return;
        const res = await fetch(`api/get-approve-user.php?id=${id}&action=${action}`);
        const result = await res.json();
        if (result.success) refreshDashboard();
    }

    function reviewStory(id) {
        window.location.href = `story-review.php?id=${id}`;
    }
</script>
<?php
require_once "../includes/footer.php";
require_once "../includes/theme.php";
?>
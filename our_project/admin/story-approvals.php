<?php 
require_once "../includes/head.php"; 
require_once "api/get-stories-data.php"; 
?>

<div class="flex min-h-screen bg-gray-50">
    <?php require_once "../includes/sidebar.php"; ?>

    <div class="flex-1 flex flex-col">
        <?php require_once "../includes/headers/header.php"; ?>

        <main class="p-8">
            <div class="max-w-6xl mx-auto">
                <h1 class="text-3xl font-bold text-gray-800 mb-8">Story Approval Queue</h1>

                <div class="flex gap-4 mb-6">
                    <div class="relative flex-1 max-w-md">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="storySearch" placeholder="Search stories by title or author..." 
                               class="w-full pl-12 pr-4 py-2 bg-white border border-gray-200 rounded-lg outline-none focus:border-primary transition-all">
                    </div>
                    <select class="bg-white border border-gray-200 rounded-lg px-4 py-2 outline-none text-gray-600">
                        <option>All Status</option>
                        <option>Pending</option>
                        <option>Accepted</option>
                    </select>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-gray-100 bg-gray-50/50">
                        <h2 class="font-bold text-gray-700">Pending Stories (<?= $totalPending ?>)</h2>
                    </div>

                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-xs uppercase text-gray-400 font-bold border-b border-gray-100">
                                <th class="px-6 py-4">Title</th>
                                <th class="px-6 py-4">Author</th>
                                <th class="px-6 py-4">Date</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50" id="storyTableBody">
                            <?php if($totalPending > 0): ?>
                                <?php while($story = mysqli_fetch_assoc($storiesResult)): ?>
                                <tr class="story-row hover:bg-gray-50/50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-800"><?= htmlspecialchars($story['title']) ?></td>
                                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($story['author_name']) ?></td>
                                    <td class="px-6 py-4 text-gray-500 text-sm"><?= date('Y-m-d', strtotime($story['created_at'])) ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-[10px] font-bold uppercase tracking-wider">
                                            <?= $story['status'] ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-2">
                                            <button class="p-2 text-gray-400 hover:text-primary transition-colors" title="View Story">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>
                                            <button onclick="handleStoryAction(<?= $story['id'] ?>, 'approve', event)" 
                                                    class="px-4 py-1.5 bg-blue-500 text-white text-xs font-bold rounded-lg hover:bg-blue-600 transition-all">
                                                Approve
                                            </button>
                                            <button onclick="handleStoryAction(<?= $story['id'] ?>, 'reject', event)" 
                                                    class="px-4 py-1.5 bg-red-500 text-white text-xs font-bold rounded-lg hover:bg-red-600 transition-all">
                                                Reject
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">No pending stories to review.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include "../includes/story-script.php"; ?>

<?php 
require_once "../includes/footer.php"; 
require_once "../includes/theme.php"; 
?>
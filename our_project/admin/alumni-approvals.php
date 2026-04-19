<?php 
require_once "../includes/head.php"; 
require_once "../auth/config.php"; 
?>

<div class="flex">
    <?php
    require_once "../includes/sidebar.php";
    ?>
    <div class="w-full">
        <?php require_once "../includes/headers/header.php";?>

        <main class="p-8">
            <div class="max-w-6xl mx-auto">
                <div class="flex justify-between items-end mb-8">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Alumni Approvals</h1>
                        <p class="text-gray-500 mt-1">Review and manage new alumni registrations.</p>
                    </div>
                </div>

                <div class="relative mb-10 max-w-lg">
                    <i class="cursor-pointer fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" id="alumniSearch" 
                        placeholder="Search by name, email, or major..." 
                        class="w-full pl-12 pr-4 py-3 bg-white border border-gray-200 rounded-xl shadow-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>

                <div id="alumniGrid" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <?php
                    // We JOIN the two tables so we can get the name from 'users' 
                    // and the graduation details from 'alumni_profiles'
                    $query = "SELECT 
                                u.id, u.first_name, u.last_name, u.email, u.profile_photo, 
                                a.major, a.graduation_year, a.bio 
                            FROM users u 
                            JOIN alumni_profiles a ON u.id = a.user_id 
                            WHERE u.role='alumni' AND u.status='pending' 
                            ORDER BY u.created_at DESC";

                    $result = mysqli_query($connector, $query);

                    if (mysqli_num_rows($result) > 0):
                        while($row = mysqli_fetch_assoc($result)):
                            
                            // Now these variables will actually have data from the database
                            $fullName = htmlspecialchars($row['first_name'] . ' ' . $row['last_name']);
                            $email    = htmlspecialchars($row['email'] ?? 'No email');
                            $major    = htmlspecialchars($row['major'] ?? 'Not Specified');
                            $gradYear = htmlspecialchars($row['graduation_year'] ?? 'N/A');
                            $bio      = htmlspecialchars($row['bio'] ?? 'No bio provided.');
                            
                            // Handle Photo logic
                            $photo = !empty($row['profile_photo']) 
                                    ? $row['profile_photo'] 
                                    : "https://ui-avatars.com/api/?name=" . urlencode($fullName) . "&background=random";
                    ?>
                    <div class="alumni-card bg-white rounded-2xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-all duration-300">
                        <div class="flex items-start gap-5">
                            <img src="<?= $photo ?>" 
                                class="w-20 h-20 rounded-2xl object-cover border border-gray-100 shadow-sm" alt="Profile">
                            
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900"><?= $fullName ?></h3>
                                        <p class="text-sm text-primary font-medium mb-3">
                                            <i class="fa-regular fa-envelope mr-1"></i> <?= $email ?>
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 gap-2 mb-5 text-sm text-gray-600">
                                    <p><i class="fa-solid fa-graduation-cap w-6 text-gray-400"></i> 
                                    <span class="font-bold">Major:</span> <?= $major ?></p>
                                    <p><i class="fa-solid fa-calendar-check w-6 text-gray-400"></i> 
                                    <span class="font-bold">Class of:</span> <?= $gradYear ?></p>
                                    
                                    <div class="mt-2 p-3 bg-gray-50 rounded-lg border border-gray-100">
                                        <span class="font-bold block text-xs uppercase text-gray-400 mb-1">Bio</span>
                                        <p class="italic text-gray-700 leading-relaxed text-xs">
                                            "<?= $bio ?>"
                                        </p>
                                    </div>
                                </div>

                                <div class="flex justify-end gap-3 pt-2 border-t border-gray-50">
                                    <button onclick="handleAction(<?= $row['id'] ?>, 'reject')" 
                                        class="px-6 py-2 bg-red-50 text-red-600 rounded-xl text-sm font-bold hover:bg-red-500 hover:text-white transition-all">
                                        Reject
                                    </button>
                                    <button onclick="handleAction(<?= $row['id'] ?>, 'approve')" 
                                        class="px-6 py-2 bg-blue-500 text-white rounded-xl text-sm font-bold hover:bg-blue-600 shadow-lg transition-all">
                                        Approve
                                    </button>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php 
                        endwhile; 
                    else:
                    ?>
                        <div class="col-span-full py-20 text-center bg-white rounded-3xl border-2 border-dashed border-gray-200">
                            <i class="fa-solid fa-circle-check text-5xl text-gray-200 mb-4"></i>
                            <p class="text-gray-400 font-medium">No pending alumni applications at the moment.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include "../includes/approve-script.php"; ?>
<?php
require_once "../includes/footer.php";
require_once "../includes/theme.php";
?>
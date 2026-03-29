<?php 
session_start();
include("../connect.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../Login.php");
    exit();
}

// ✅ FIXED: Secure user query
$id = (int)$_SESSION['id'];
$stmt = $conn->prepare("SELECT * FROM accounts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Navbar user info
if ($user) {
    $first_name = $user['first_name'] ?? 'User';
    $last_name = $user['last_name'] ?? '';
    $nav_avatar = !empty($user['avatar']) ? $user['avatar'] : 'user.png';
    $student_number = $user['student_numbers'] ?? 'Student';
    $role = $user['role'] ?? 'User';
} else {
    $first_name = 'User';
    $last_name = '';
    $nav_avatar = 'user.png';
    $student_number = 'Student';
    $role = 'User';
}

if(isset($_GET['id'])){
    $book_id = (int)$_GET['id'];

    // ✅ SECURE QUERY
    $stmt = $conn->prepare("SELECT * FROM books WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
    } else {
        echo "<script> 
                Swal.fire({
                    icon: 'error',
                    title: 'No Record Found',
                    text: 'Book not found!',
                    timer: 2000
                }).then(() => {
                    window.location.href='../admin/view-book.php';
                });
              </script>";
        exit();
    }
    $stmt->close();
} else {
    echo "<script> 
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No ID specified!',
                timer: 2000
            }).then(() => {
                window.location.href='../admin/view-book.php';
            });
          </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Update Book - <?= htmlspecialchars($row['title']) ?></title>

    <link rel="icon" type="image/x-icon" href="../assets/img/avatars/books.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../../assets/vendor/fonts/iconify-icons.css">
    <link rel="stylesheet" href="../../assets/vendor/libs/node-waves/node-waves.css">
    <link rel="stylesheet" href="../../assets/vendor/css/core.css">
    <link rel="stylesheet" href="../../assets/css/demo.css">
    <link rel="stylesheet" href="../../assets/css/custom.css">
    <link rel="stylesheet" href="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css">
    
    <script src="../../assets/vendor/js/helpers.js"></script>
    <script src="../../assets/js/config.js"></script>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Sidebar -->
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="../index.php" class="app-brand-link">
                        <span class="app-brand-logo demo me-1">
                            <img src="../../assets/img/backgrounds/logo2.jpg" class="img-fluid" alt="Logo">
                        </span>
                    </a>
                    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                        <i class="menu-toggle-icon d-xl-inline-block align-middle"></i>
                    </a>
                </div>
                <div class="menu-inner-shadow"></div>
                <ul class="menu-inner py-1">
                    <li class="menu-item">
                        <a href="../index.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-home-smile-line"></i>
                            <div>Dashboard</div>
                        </a>
                    </li>
                    <li class="menu-header mt-7"><span class="menu-header-text">User Management</span></li>
                    <li class="menu-item"><a href="../borrower.php" class="menu-link"><i class="menu-icon icon-base ri ri-user-line"></i><div>Manage Borrowers</div></a></li>
                    <li class="menu-item"><a href="../librarian.php" class="menu-link"><i class="menu-icon icon-base ri ri-shield-user-line"></i><div>Manage Librarians</div></a></li>
                    <li class="menu-item"><a href="../add/add-user.php" class="menu-link"><i class="menu-icon icon-base ri ri-user-add-line"></i><div>Add User</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Book Management</span></li>        
                    <li class="menu-item active">
                        <a href="view-book.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-book-shelf-line"></i>
                            <div>View All Books</div>
                        </a>
                    </li> 
                    <li class="menu-item"><a href="../add/add-book.php" class="menu-link"><i class="menu-icon icon-base ri ri-add-circle-line"></i><div>Add Book</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Category Management</span></li>   
                    <li class="menu-item"><a href="view-categ.php" class="menu-link"><i class="menu-icon icon-base ri ri-bookmark-line"></i><div>View Categories</div></a></li>
                    <li class="menu-item"><a href="../add/add-categ.php" class="menu-link"><i class="menu-icon icon-base ri ri-add-circle-line"></i><div>Add Category</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Borrow & Return</span></li>  
                    <li class="menu-item"><a href="view-borrow-books.php" class="menu-link"><i class="menu-icon icon-base ri ri-contacts-book-2-line"></i><div>Borrowed Books</div></a></li>
                    <li class="menu-item"><a href="../track-borrowed-books.php" class="menu-link"><i class="menu-icon icon-base ri ri-calendar-schedule-line"></i><div>Returned Books</div></a></li> 
                    <li class="menu-header mt-7"><span class="menu-header-text">Reports</span></li>
                    <li class="menu-item"><a href="view-history.php" class="menu-link"><i class="menu-icon icon-base ri ri-history-line"></i><div>Borrowing History</div></a></li>
                    <li class="menu-item"><a href="../overdue.php" class="menu-link"><i class="menu-icon icon-base ri ri-alarm-warning-line"></i><div>Overdue List</div></a></li>
                </ul>
            </aside>

            <div class="layout-page">
                <!-- Modern Navbar -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
                        <a class="nav-link px-0 me-xl-6" href="javascript:void(0)">
                            <i class="icon-base ri ri-menu-line icon-md"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center w-100 justify-content-end">
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar avatar-online position-relative">
                                            <img src="../../uploads/<?= htmlspecialchars($nav_avatar) ?>" 
                                                 alt="<?= htmlspecialchars($first_name) ?>"
                                                 class="w-px-40 h-px-40 rounded-circle object-fit-cover"
                                                 style="width: 40px; height: 40px; object-fit: cover;"
                                                 onerror="this.src='../../assets/img/avatars/1.png'">
                                        </div>
                                        <div class="d-none d-md-block">
                                            <h6 class="mb-0 fw-semibold text-truncate" style="max-width: 150px; font-size: 14px;">
                                                <?= htmlspecialchars($first_name . ' ' . $last_name) ?>
                                            </h6>
                                            <small class="text-muted text-truncate d-block" style="max-width: 150px;">
                                                <?= htmlspecialchars($role) ?>
                                            </small>
                                        </div>
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 280px;">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="../../uploads/<?= htmlspecialchars($nav_avatar) ?>" 
                                                             alt="<?= htmlspecialchars($first_name) ?>"
                                                             class="w-px-40 h-px-40 rounded-circle object-fit-cover"
                                                             style="width: 40px; height: 40px; object-fit: cover;"
                                                             onerror="this.src='../../assets/img/avatars/1.png'">
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <span class="fw-semibold d-block mb-1"><?= htmlspecialchars($student_number) ?></span>
                                                    <small class="text-body-secondary"><?= htmlspecialchars($role) ?></small>
                                                    <?php if (isset($student_number) && $role === 'Student'): ?>
                                                        <br><small class="text-primary"><?= htmlspecialchars($student_number) ?></small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li><div class="dropdown-divider"></div></li>
                                   
                                    <li><div class="dropdown-divider"></div></li>
                                    <li>
                                        <div class="d-grid px-4 pt-2 pb-1">
                                            <a class="btn btn-danger d-flex align-items-center" href="../logout.php">
                                                <i class="ri ri-logout-box-r-line me-2 ri-xs"></i>
                                                <small class="align-middle">Logout</small>
                                            </a>
                                        </div>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>

                <!-- Content (ORIGINAL FLOW - ENHANCED STYLE) -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <!-- Page Header -->
                        <div class="row mb-4">
                            <div class="col">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar bg-primary text-white rounded" style="width: 60px; height: 60px;">
                                        <i class="ri-edit-2-line fs-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="mb-1 fw-bold">Update Book</h3>
                                        <small class="text-muted">Book ID: #<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto">
                                <a href="../view/view-book.php" class="btn btn-outline-secondary">
                                    <i class="ri-arrow-left-line me-1"></i>Back to Books
                                </a>
                            </div>
                        </div>

                        <!-- Form Card (ORIGINAL FLOW) -->
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="ri-book-line me-2 text-primary"></i>Edit Book Details
                                </h5>
                                <span class="badge bg-primary"><?= htmlspecialchars($row['title']) ?></span>
                            </div>
                            <div class="card-body">
                                <form action="../edit/edit-books.php" method="POST" id="updateBookForm">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    
                                    <!-- Book Number (READONLY - ORIGINAL) -->
                                    <div class="row mb-4">
                                        <label class="col-sm-2 col-form-label fw-semibold">Book Number</label>
                                        <div class="col-sm-10">
                                            <input type="text" 
                                                   value="<?= htmlspecialchars($row['book_number']) ?>" 
                                                   readonly
                                                   name="book_number" 
                                                   class="form-control bg-light" 
                                                   id="bookNumber" />
                                        </div>
                                    </div>

                                    <!-- Title -->
                                    <div class="row mb-4">
                                        <label class="col-sm-2 col-form-label fw-semibold" for="title">Title <span class="text-danger">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" 
                                                   value="<?= htmlspecialchars($row['title']) ?>"
                                                   name="title" 
                                                   class="form-control" 
                                                   id="title" 
                                                   placeholder="Enter book title"
                                                   required />
                                        </div>
                                    </div>

                                    <!-- Author -->
                                    <div class="row mb-4">
                                        <label class="col-sm-2 col-form-label fw-semibold" for="author">Author <span class="text-danger">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" 
                                                   value="<?= htmlspecialchars($row['author']) ?>"
                                                   name="author" 
                                                   class="form-control" 
                                                   id="author" 
                                                   placeholder="Enter author name"
                                                   required />
                                        </div>
                                    </div>

                                    <!-- Publisher -->
                                    <div class="row mb-4">
                                        <label class="col-sm-2 col-form-label fw-semibold" for="publisher">Publisher</label>
                                        <div class="col-sm-10">
                                            <input type="text" 
                                                   value="<?= htmlspecialchars($row['publisher']) ?>"
                                                   name="publisher" 
                                                   class="form-control" 
                                                   id="publisher" 
                                                   placeholder="Enter publisher" />
                                        </div>
                                    </div>

                                    <!-- Publication Year -->
                                    <div class="row mb-4">
                                        <label class="col-sm-2 col-form-label fw-semibold" for="publication_year">Year</label>
                                        <div class="col-sm-10">
                                            <input type="number" 
                                                   value="<?= htmlspecialchars($row['publication_year']) ?>"
                                                   name="publication_year" 
                                                   class="form-control" 
                                                   id="publication_year" 
                                                   min="1900" 
                                                   max="<?= date('Y') + 1 ?>"
                                                   placeholder="e.g. 2024" />
                                        </div>
                                    </div>

                                    <!-- Category -->
                                    <div class="row mb-4">
                                        <label class="col-sm-2 col-form-label fw-semibold" for="category">Category <span class="text-danger">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" 
                                                   value="<?= htmlspecialchars($row['category']) ?>"
                                                   name="category" 
                                                   class="form-control" 
                                                   id="category" 
                                                   placeholder="e.g. Fiction, Science"
                                                   required />
                                        </div>
                                    </div>

                                    <!-- Quantity -->
                                    <div class="row mb-4">
                                        <label class="col-sm-2 col-form-label fw-semibold" for="available_copies">Available Copies</label>
                                        <div class="col-sm-10">
                                            <input type="number" 
                                                   value="<?= htmlspecialchars($row['available_copies']) ?>"
                                                   name="available_copies" 
                                                   class="form-control" 
                                                   id="available_copies" 
                                                   min="0" 
                                                   placeholder="0" />
                                        </div>
                                    </div>

                                    <!-- Action Buttons (ORIGINAL FLOW) -->
                                    <div class="row justify-content-end">
                                        <div class="col-sm-10">
                                            <button type="submit" name="update" class="btn btn-primary waves-effect waves-light px-4">
                                                <i class="ri-save-3-line me-2"></i>Save Changes
                                            </button>
                                            <a href="../view/view-book.php" class="btn btn-outline-secondary ms-2">
                                                <i class="ri-close-circle-line me-2"></i>Cancel
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="content-footer footer bg-footer-theme">
                    <div class="container-xxl">
                        <div class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                            <div class="mb-2 mb-md-0">
                                © <script>document.write(new Date().getFullYear());</script> Borrowing Management System
                            </div>
                        </div>
                    </div>
                </footer>
                <div class="content-backdrop fade"></div>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <!-- Scripts -->
    <script src="../../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../../assets/vendor/libs/popper/popper.js"></script>
    <script src="../../assets/vendor/js/bootstrap.js"></script>
    <script src="../../assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../../assets/vendor/js/menu.js"></script>
    <script src="../../assets/js/sweetalert2.all.min.js"></script>
    <script src="../../assets/js/main.js"></script>

    <!-- Form Validation & Submit Handler -->
    <script>
    $(document).ready(function() {
        // Form validation
        $('#updateBookForm').on('submit', function(e) {
            const title = $('#title').val().trim();
            const author = $('#author').val().trim();
            const category = $('#category').val().trim();

            if(!title || !author || !category) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Fields',
                    text: 'Please fill in all required fields (Title, Author, Category)',
                    timer: 3000
                });
                return false;
            }

            // Success confirmation
            Swal.fire({
                title: 'Updating book...',
                text: 'Please wait',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });
        });

        // Real-time validation
        $('#title, #author, #category').on('blur', function() {
            if($(this).val().trim() === '') {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
    });
    </script>

    <!-- Perfect Styles (ORIGINAL FLOW ENHANCED) -->
    <style>
        .avatar-online::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid white;
            background-color: #10b981;
            box-shadow: 0 0 0 2px #fff;
        }

        /* DROPDOWN 100% FIX */
        .dropdown-toggle {
            padding: 0.375rem 0.5rem !important;
            border-radius: 0.375rem !important;
            border: 1px solid transparent !important;
            transition: all 0.2s ease !important;
        }
                                                        
        .dropdown-toggle:hover {
            background-color: #f8f9fa !important;
            border-color: #dee2e6 !important;
            color: #495057 !important;
        }
                                                        
        .dropdown-menu {
            min-width: 160px !important;
            margin-top: 0.5rem !important;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15) !important;
            border: 1px solid #dee2e6 !important;
            border-radius: 0.5rem !important;
        }
                                                        
        .dropdown-item {
            padding: 0.5rem 1rem !important;
            font-size: 0.875rem !important;
            border-radius: 0.375rem !important;
        }
                                                        
        .dropdown-item:hover {
            background-color: #e9ecef !important;
            color: #212529 !important;
        }

        /* Card enhancements */
        .card {
            box-shadow: 0 0.25rem 1rem rgba(161, 172, 184, 0.2);
            border: 1px solid rgba(0, 0, 0, 0.075);
            border-radius: 1rem;
        }

        .card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 1rem 1rem 0 0 !important;
            border-bottom: 1px solid #dee2e6;
        }

        /* Form styling */
        .form-control {
            border-radius: 0.75rem;
            border: 1px solid #e9ecef;
            padding: 0.875rem 1.25rem;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: #fff;
        }

        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.15);
            background: #fff;
        }

        .form-control.bg-light {
            background: #f8f9fa !important;
            color: #6c757d;
        }

        .col-form-label {
            font-weight: 600;
            color: #495057;
            font-size: 0.95rem;
        }

        /* Button styling */
        .btn {
            border-radius: 0.75rem;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #10b981, #059669);
            box-shadow: 0 0.25rem 0.5rem rgba(16, 185, 129, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(16, 185, 129, 0.4);
        }

        .btn-outline-secondary {
            border-color: #dee2e6;
        }

        .btn-outline-secondary:hover {
            background: #f8f9fa;
            transform: translateY(-1px);
        }

        /* Page header */
        h3 {
            font-weight: 700;
            background: linear-gradient(135deg, #10b981, #059669);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Labels */
        .col-form-label span.text-danger {
            color: #dc3545 !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .row > [class*="col-"] {
                margin-bottom: 1rem;
            }
            
            .card-header .d-flex {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }

        /* Form row spacing */
        .row.mb-4 {
            margin-bottom: 1.75rem !important;
        }

        /* Success feedback */
        .is-valid {
            border-color: #10b981 !important;
            background: rgba(16, 185, 129, 0.05) !important;
        }

        .is-invalid {
            border-color: #dc3545 !important;
            background: rgba(220, 53, 69, 0.05) !important;
        }

        /* Sidebar active state */
        .menu-item.active .menu-link {
            background: linear-gradient(90deg, rgba(16, 185, 129, 0.1), transparent);
            border-left: 3px solid #10b981;
        }
    </style>
</body>
</html>
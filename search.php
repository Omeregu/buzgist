<?php
require_once 'config/db.php';

// Get search keyword from URL parameter
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

// Initialize search results array
$search_results = [];
$search_count = 0;

// If keyword is provided, search the database
if (!empty($keyword)) {
    // Prepare SQL query to search in title and content
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category 
        FROM posts p 
        JOIN categories c ON p.category_id = c.id 
        WHERE p.status='published' 
        AND (p.title LIKE ? OR p.content LIKE ?)
        ORDER BY p.created_at DESC
    ");
    
    // Execute with wildcard search
    $search_term = '%' . $keyword . '%';
    $stmt->execute([$search_term, $search_term]);
    $search_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $search_count = count($search_results);
}

// Fetch popular posts for sidebar
$popular_posts = [];
$column_categories = ['Politics', 'Sports', 'Entertainment', 'Business'];
foreach ($column_categories as $cat) {
    $stmt = $pdo->prepare("SELECT p.*, c.name as category FROM posts p JOIN categories c ON p.category_id = c.id WHERE LOWER(c.name) = LOWER(?) AND p.status='published' ORDER BY p.created_at DESC LIMIT 1");
    $stmt->execute([$cat]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($post) {
        $popular_posts[] = $post;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Search Results - BUZZGIST</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Search Results" name="keywords">
    <meta content="Search Results" name="description">

    <!-- Favicon -->
    <link href="img/BuzzGist_logo.jpeg" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">  

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid d-none d-lg-block">
        <div class="row align-items-center bg-dark px-lg-5">
            <div class="col-lg-9">
                <nav class="navbar navbar-expand-sm bg-dark p-0">
                    <ul class="navbar-nav ml-n2">
                        <li class="nav-item border-right border-secondary">
                            <a class="nav-link text-body small" href="#"><?php echo date('l, F j, Y'); ?></a>
                        </li>
                        <li class="nav-item border-right border-secondary">
                            <a class="nav-link text-body small" href="#">Advertise</a>
                        </li>
                        <li class="nav-item border-right border-secondary">
                            <a class="nav-link text-body small" href="#">Contact</a>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="col-lg-3 text-right d-none d-md-block">
                <nav class="navbar navbar-expand-sm bg-dark p-0">
                    <ul class="navbar-nav ml-auto mr-n2">
                        <li class="nav-item">
                            <a class="nav-link text-body" href="#"><small class="fab fa-twitter"></small></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-body" href="#"><small class="fab fa-facebook-f"></small></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-body" href="#"><small class="fab fa-linkedin-in"></small></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-body" href="#"><small class="fab fa-instagram"></small></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-body" href="#"><small class="fab fa-google-plus-g"></small></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-body" href="#"><small class="fab fa-youtube"></small></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
        <div class="row align-items-center bg-white py-3 px-lg-5">
            <div class="col-lg-4">
                <a href="index.php" class="navbar-brand p-0 d-none d-lg-block">
                    <img style='height:100px; width: 200px' src='img/buzzlogo.png'>
                </a>
            </div>
            <div class="col-lg-8 text-center text-lg-right">
                <a href="https://fynetech-ict.name.ng/" target='blank'><img class="img-fluid" src="img/adf.png" alt="No ADD Available"></a>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <div class="container-fluid p-0">
        <nav class="navbar navbar-expand-lg bg-dark navbar-dark py-2 py-lg-0 px-lg-5">
            <a href="index.php" class="navbar-brand d-block d-lg-none">
                <h1 class="m-0 display-4 text-uppercase text-primary">BUZZ<span class="text-white font-weight-normal">GIST</span></h1>
            </a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between px-0 px-lg-3" id="navbarCollapse">
                <div class="navbar-nav mr-auto py-0">
                    <a href="index.php" class="nav-item nav-link">HOME</a>
                    <a href="politics.php" class="nav-item nav-link">POLITICS</a>
                    <a href="business.php" class="nav-item nav-link">BUSINESS</a>
                    <a href="sports.php" class="nav-item nav-link">SPORTS</a>
                    <a href="entertainment.php" class="nav-item nav-link">ENTERTAINMENT</a>
                    <a href="contact.html" class="nav-item nav-link">Contact</a>
                </div>
                <div class="navbar-nav ml-auto py-0">
                    <a href="login.php" class="nav-item nav-link" data-toggle="modal" data-target="#loginModal">Login</a>
                    <a href="register.php" class="nav-item nav-link" data-toggle="modal" data-target="#registerModal">Register</a>
                </div>
                <form action="search.php" method="GET" class="input-group ml-auto d-none d-lg-flex" style="width: 100%; max-width: 300px;">
                    <input type="text" name="keyword" class="form-control border-0" placeholder="Keyword" value="<?php echo htmlspecialchars($keyword); ?>" required>
                    <div class="input-group-append">
                        <button type="submit" class="input-group-text bg-primary text-dark border-0 px-3"><i class="fa fa-search"></i></button>
                    </div>
                </form>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->

    <!-- Search Results Start -->
    <div class="container-fluid py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Search Header -->
                    <div class="section-title mb-3">
                        <h4 class="m-0 text-uppercase font-weight-bold">
                            <?php if (!empty($keyword)): ?>
                                Search Results for "<?php echo htmlspecialchars($keyword); ?>"
                            <?php else: ?>
                                Search
                            <?php endif; ?>
                        </h4>
                        <?php if (!empty($keyword)): ?>
                            <p class="text-secondary font-weight-medium">Found <?php echo $search_count; ?> result<?php echo $search_count != 1 ? 's' : ''; ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($keyword)): ?>
                        <!-- No search keyword -->
                        <div class="bg-white border border-top-0 p-4 mb-3">
                            <p class="mb-0">Please enter a keyword to search.</p>
                        </div>
                    <?php elseif ($search_count > 0): ?>
                        <!-- Display search results -->
                        <?php foreach ($search_results as $post): ?>
                            <div class="mb-3">
                                <div class="position-relative">
                                    <div class="image-container">
                                        <img class="news-img" src="<?php echo htmlspecialchars(!empty($post['image']) && strpos($post['image'], 'img/') !== 0 ? 'uploads/' . $post['image'] : (!empty($post['image']) ? $post['image'] : 'img/news-700x435-1.jpg')); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                                    </div>
                                    <div class="bg-white border border-top-0 p-4">
                                        <div class="mb-2">
                                            <a class="badge badge-primary text-uppercase font-weight-semi-bold p-2 mr-2" href="category.php?cat=<?php echo urlencode(strtolower($post['category'])); ?>"><?php echo htmlspecialchars($post['category']); ?></a>
                                            <a class="text-body" href=""><small><?php echo date('M d, Y', strtotime($post['created_at'])); ?></small></a>
                                        </div>
                                        <a class="h4 d-block mb-3 text-secondary text-uppercase font-weight-bold" href="single.php?id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a>
                                        <p class="m-0">
                                            <?php 
                                            // Display excerpt (first 200 characters of content)
                                            $excerpt = strip_tags($post['content']);
                                            echo htmlspecialchars(strlen($excerpt) > 200 ? substr($excerpt, 0, 200) . '...' : $excerpt);
                                            ?>
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-between bg-white border border-top-0 p-4">
                                        <div class="d-flex align-items-center">
                                            <img class="rounded-circle mr-2" src="img/user.jpg" width="25" height="25" alt="">
                                            <small><?php echo htmlspecialchars($post['author'] ?? 'Admin'); ?></small>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <small class="ml-3"><i class="far fa-eye mr-2"></i>Views</small>
                                            <small class="ml-3"><i class="far fa-comment mr-2"></i>Comments</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- No results found -->
                        <div class="bg-white border border-top-0 p-4 mb-3">
                            <p class="mb-0">No posts found matching "<?php echo htmlspecialchars($keyword); ?>". Please try a different keyword.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Sidebar Start -->
                <div class="col-lg-4">
                    <!-- Social Follow Start -->
                    <div class="mb-3">
                        <div class="section-title mb-0">
                            <h4 class="m-0 text-uppercase font-weight-bold">Follow Us</h4>
                        </div>
                        <div class="bg-white border border-top-0 p-3">
                            <a href="" class="d-block w-100 text-white text-decoration-none mb-3" style="background: #39569E;">
                                <i class="fab fa-facebook-f text-center py-4 mr-3" style="width: 65px; background: rgba(0, 0, 0, .2);"></i>
                                <span class="font-weight-medium">12,345 Fans</span>
                            </a>
                            <a href="" class="d-block w-100 text-white text-decoration-none mb-3" style="background: #52AAF4;">
                                <i class="fab fa-twitter text-center py-4 mr-3" style="width: 65px; background: rgba(0, 0, 0, .2);"></i>
                                <span class="font-weight-medium">12,345 Followers</span>
                            </a>
                            <a href="" class="d-block w-100 text-white text-decoration-none mb-3" style="background: #C8359D;">
                                <i class="fab fa-instagram text-center py-4 mr-3" style="width: 65px; background: rgba(0, 0, 0, .2);"></i>
                                <span class="font-weight-medium">12,345 Followers</span>
                            </a>
                            <a href="" class="d-block w-100 text-white text-decoration-none mb-3" style="background: #DC472E;">
                                <i class="fab fa-youtube text-center py-4 mr-3" style="width: 65px; background: rgba(0, 0, 0, .2);"></i>
                                <span class="font-weight-medium">12,345 Subscribers</span>
                            </a>
                        </div>
                    </div>
                    <!-- Social Follow End -->

                    <!-- Ads Start -->
                    <div class="mb-3">
                        <div class="section-title mb-0">
                            <h4 class="m-0 text-uppercase font-weight-bold">Advertisement</h4>
                        </div>
                        <div class="bg-white text-center border border-top-0 p-3">
                            <a href=""><img class="img-fluid" src="img/buzzlogo.png" alt=""></a>
                        </div>
                    </div>
                    <!-- Ads End -->

                    <!-- Popular News Start -->
                    <div class="mb-3">
                        <div class="section-title mb-0">
                            <h4 class="m-0 text-uppercase font-weight-bold">Popular News</h4>
                        </div>
                        <div class="bg-white border border-top-0 p-3">
                            <?php if (count($popular_posts) > 0): ?>
                                <?php foreach ($popular_posts as $post): ?>
                                    <div class="d-flex align-items-center bg-white mb-3" style="height: 110px;">
                                        <img class="img-fluid" src="<?php echo htmlspecialchars(!empty($post['image']) && strpos($post['image'], 'img/') !== 0 ? 'uploads/' . $post['image'] : (!empty($post['image']) ? $post['image'] : 'img/news-110x110-1.jpg')); ?>" alt="" style="width: 110px; height: 110px; object-fit: cover;">
                                        <div class="w-100 h-100 px-3 d-flex flex-column justify-content-center border border-left-0">
                                            <div class="mb-2">
                                                <a class="badge badge-primary text-uppercase font-weight-semi-bold p-1 mr-2" href=""><?php echo htmlspecialchars($post['category']); ?></a>
                                                <a class="text-body" href=""><small><?php echo date('M d, Y', strtotime($post['created_at'])); ?></small></a>
                                            </div>
                                            <a class="h6 m-0 text-secondary text-uppercase font-weight-bold" href="single.php?id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars(strlen($post['title']) > 50 ? substr($post['title'], 0, 50) . '...' : $post['title']); ?></a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="d-flex align-items-center bg-white mb-3" style="height: 110px;">
                                    <img class="img-fluid" src="img/news-110x110-1.jpg" alt="">
                                    <div class="w-100 h-100 px-3 d-flex flex-column justify-content-center border border-left-0">
                                        <div class="mb-2">
                                            <a class="badge badge-primary text-uppercase font-weight-semi-bold p-1 mr-2" href="">News</a>
                                            <a class="text-body" href=""><small><?php echo date('M d, Y'); ?></small></a>
                                        </div>
                                        <a class="h6 m-0 text-secondary text-uppercase font-weight-bold" href="">No popular news available</a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- Popular News End -->

                    <!-- Tags Start -->
                    <div class="mb-3">
                        <div class="section-title mb-0">
                            <h4 class="m-0 text-uppercase font-weight-bold">Tags</h4>
                        </div>
                        <div class="bg-white border border-top-0 p-3">
                            <div class="d-flex flex-wrap m-n1">
                                <a href="politics.php" class="btn btn-sm btn-outline-secondary m-1">Politics</a>
                                <a href="business.php" class="btn btn-sm btn-outline-secondary m-1">Business</a>
                                <a href="sports.php" class="btn btn-sm btn-outline-secondary m-1">Sports</a>
                                <a href="entertainment.php" class="btn btn-sm btn-outline-secondary m-1">Entertainment</a>
                            </div>
                        </div>
                    </div>
                    <!-- Tags End -->
                </div>
                <!-- Sidebar End -->
            </div>
        </div>
    </div>
    <!-- Search Results End -->

    <!-- Footer Start -->
    <div class="container-fluid bg-dark pt-5 px-sm-3 px-md-5 mt-5">
        <div class="row py-4">
            <div class="col-lg-3 col-md-6 mb-5">
                <h5 class="mb-4 text-white text-uppercase font-weight-bold">Get In Touch</h5>
                <p class="font-weight-medium"><i class="fa fa-map-marker-alt mr-2"></i>OXFORD STREET DUTSE ABUJA</p>
                <p class="font-weight-medium"><i class="fa fa-phone-alt mr-2"></i>08168399933</p>
                <p class="font-weight-medium"><i class="fa fa-envelope mr-2"></i>fyneprints8@gmail.com</p>
                <h6 class="mt-4 mb-3 text-white text-uppercase font-weight-bold">Follow Us</h6>
                <div class="d-flex justify-content-start">
                    <a class="btn btn-lg btn-secondary btn-lg-square mr-2" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-lg btn-secondary btn-lg-square mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-lg btn-secondary btn-lg-square mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-lg btn-secondary btn-lg-square mr-2" href="#"><i class="fab fa-instagram"></i></a>
                    <a class="btn btn-lg btn-secondary btn-lg-square" href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h5 class="mb-4 text-white text-uppercase font-weight-bold">Categories</h5>
                <div class="m-n1">
                    <a href="politics.php" class="btn btn-sm btn-secondary m-1">Politics</a>
                    <a href="business.php" class="btn btn-sm btn-secondary m-1">Business</a>
                    <a href="sports.php" class="btn btn-sm btn-secondary m-1">Sports</a>
                    <a href="entertainment.php" class="btn btn-sm btn-secondary m-1">Entertainment</a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid py-4 px-sm-3 px-md-5" style="background: #111111;">
        <p class="m-0 text-center">&copy; <a href="#">BUZZGIST</a>. All Rights Reserved. 
        Design by <a href="https://fynetech-ict.name.ng/">FYNETECH</a><br>
        Distributed by <a href="https://fynetech-ict.name.ng/">FYNETECH</a>
        </p>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-square back-to-top"><i class="fa fa-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
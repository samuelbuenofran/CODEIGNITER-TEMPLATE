<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/"><i class="fas fa-bookmark"></i> Resource Manager</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/resources/add"><i class="fas fa-plus"></i> Add Resource</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <h1>Welcome to Resource Manager</h1>
                <p class="lead">Organize and manage all your valuable resources in one place.</p>
                
                <div class="row g-3">
                    <?php foreach ($categories as $key => $name): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-<?= $this->getCategoryIcon($key) ?> fa-3x text-primary mb-3"></i>
                                <h5 class="card-title"><?= $name ?></h5>
                                <a href="/resources/category/<?= $key ?>" class="btn btn-primary">View Resources</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-search"></i> Search Resources</h5>
                    </div>
                    <div class="card-body">
                        <form action="/resources/search" method="get">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="q" placeholder="Search resources..." required>
                            </div>
                            <div class="mb-3">
                                <select name="category" class="form-select">
                                    <option value="">All Categories</option>
                                    <?php foreach ($categories as $key => $name): ?>
                                    <option value="<?= $key ?>"><?= $name ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Search</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Helper function for category icons
function getCategoryIcon($category) {
    $icons = [
        'software' => 'laptop-code',
        'hardware' => 'microchip',
        'books' => 'book',
        'courses' => 'graduation-cap',
        'schools' => 'school',
        'facebook_groups' => 'users',
        'instagram_pages' => 'camera',
        'websites' => 'globe',
        'subreddits' => 'comments'
    ];
    return $icons[$category] ?? 'bookmark';
}
?>
<?php
namespace Pages;

use Api\Constants\PostStatus;
use Api\Entities\Post;
use Api\Dtos\JwtUser;
use Api\Services\PostService;
use Api\Utilities\CommonUtility;

require_once __DIR__ . '/../api/constants/PostStatus.php';
require_once __DIR__ . '/../api/utilities/CommonUtility.php';
require_once __DIR__ . '/../api/entities/Post.php';
require_once __DIR__ . '/../api/dtos/JwtUser.php';
require_once __DIR__ . '/../api/services/PostService.php';

$slug = isset($_GET['slug']) && is_string($_GET['slug']) ? trim($_GET['slug']) : '';
$postId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$user = CommonUtility::getUserFromTokenCookie();
$postService = PostService::getInstance();

$post = $postService->getPostMetadata(
    $postId !== false && $postId !== null ? $postId : null,
    $slug !== '' ? $slug : null
);


if ($post === null) {
    header("Location: /error_pages/404.html");
    exit;
}
if (!isPublishedPost($post) && checkPostAccessPermission($post, $user) === false) {
    header("Location: /error_pages/403.html");
    exit;
}

$pageTitle = $post->title ?? '';
$pageDescription = $post->description ?? '';
$coverImage = $post->cover_image ?? '';

function isPublishedPost(Post $post) {
    return $post->post_status === PostStatus::PUBLISHED;
}

function checkPostAccessPermission(Post $post, ?JwtUser $user) {
    if($user == null){
        return false;
    }
    if($user->role === 'ADMIN') {
        return true;
    }
    if($user->id === $post->author_id) {
        return true;
    }
    if($post->post_status === PostStatus::PUBLISHED) {
        return true;
    }
    return false;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= CommonUtility::escapeSpecialCharacters($pageTitle) ?></title>
    <meta name="description" content="<?= CommonUtility::escapeSpecialCharacters($pageDescription) ?>">
    <meta charset="UTF-8">
    <meta property="og:title" content="<?= CommonUtility::escapeSpecialCharacters($pageTitle) ?>">
    <meta property="og:description" content="<?= CommonUtility::escapeSpecialCharacters($pageDescription) ?>">
    <?php if ($coverImage !== ''): ?>
    <meta property="og:image" content="<?= CommonUtility::escapeSpecialCharacters($coverImage) ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="<?= $coverImage !== '' ? 'summary_large_image' : 'summary' ?>">
    <meta name="twitter:title" content="<?= CommonUtility::escapeSpecialCharacters($pageTitle) ?>">
    <meta name="twitter:description" content="<?= CommonUtility::escapeSpecialCharacters($pageDescription) ?>">
    <?php if ($coverImage !== ''): ?>
    <meta name="twitter:image" content="<?= CommonUtility::escapeSpecialCharacters($coverImage) ?>">
    <?php endif; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/base.css">
    <link rel="stylesheet" href="../assets/css/posts.css">
    <link rel="stylesheet" href="../assets/css/common_post.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/highlight.js@11.11.1/styles/atom-one-dark.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&family=Lora:ital,wght@0,400..700;1,400..700&family=Playfair:ital,opsz,wght@0,5..1200,300..900;1,5..1200,300..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/quill.snow.css">
    <link href="../assets/libs/quill-table-better.css" rel="stylesheet" />
    <link href="../assets/libs/quill-mermaid-style.css" rel="stylesheet" />
    <script type="module" src="../js/common.js"></script>
    <script src="../assets/libs/highlight_11-11-1.min.js"></script>
    <script src="../assets/libs/quill.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/mermaid@11/dist/mermaid.min.js"></script>
    <script src="../assets/libs/quill-table-better.js"></script>
    <script src="../assets/libs/quill-mermaid-module.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/js/all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/interactjs@1.10.27/dist/interact.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.45/dist/katex.css" integrity="sha384-DLNWBifkkOES5azVMtIZ7RYukF2HBwDMBcPyDl6VnXTdJKlv5aO1s6mnOLE0QUyP" crossorigin="anonymous">
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.45/dist/katex.js" integrity="sha384-SReR3XDzHJ+xHgprjPZ5oBp+3gHv4arv/iWnz2PGnkUH8lAYzPIIxY0C+I6F2G/o" crossorigin="anonymous"></script>
    <script type="module" src="../js/editor_configurations.js"></script>
    <script type="module" src="../js/post_detail.js"></script>
</head>

<body>
    <nav class="post-navbar">
        <div class="container">
            <div class="post-navbar-brand"><a href="/">Linh's Blog</a></div>
            <div class="post-navbar-search search-group">
                <input id="searchInput" class="form-control" type="search" placeholder="Search posts..."
                    aria-label="Search">
                <button id="btnSearch" class="btn-search" type="button">
                    <img src="../assets/icons/search-icon.svg" alt="search icon">
                </button>
                <div id="searchDropdown" class="search-dropdown"></div>
            </div>
        </div>
    </nav>

    <div class="post-container">
        <div class="main-content">
            <img id="postCoverImage"
                <?php if ($coverImage !== ''): ?>
                src="<?= CommonUtility::escapeSpecialCharacters($coverImage) ?>"
                <?php else: ?>
                src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80"
                <?php endif; ?>
                alt="Cover" class="cover-image">
            <div class="title" id="postTitle"><?= CommonUtility::escapeSpecialCharacters($pageTitle) ?></div>
            <div class="meta">Created at: <span id="postCreatedAt">June 15, 2025</span></div>
            <div class="meta">Updated at: <span id="postUpdatedAt">June 15, 2025</span></div>
            <div class="tags" id="tagsContainer">
                <span class="tag">Web Development</span>
                <span class="tag">HTML</span>
                <span class="tag">CSS</span>
                <span class="tag">Tutorial</span>
            </div>
            <div class="description" id="postDescription"><?= CommonUtility::escapeSpecialCharacters($pageDescription) ?></div>
            <div class="content" id="postContent"></div>
        </div>
        <aside class="toc">
            <div class="toc-wrapper" id="tocWrapper">
                <h3 class="hl-center-text">Table of Contents</h3>
                <div id="tableOfContent"></div>
            </div>
        </aside>
    </div>
    <div class="top-link">
        <div class="btn-group-wrapper p-2 bg-white w-100">
            <!-- edit button -->
            <a href="../pages/edit_post.html?id=<?= $post->post_id ?? '' ?>" class="button primary-button hl-display-none" id="editPostButton">
                <i class="fa fa-edit" aria-hidden="true"></i>
                <span>Edit</span>
            </a>
            <button class="button primary-button" onclick="window.scrollTo({top:0})">
                <i class="fa fa-arrow-up" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    <script type="module" src="../js/common_post.js"></script>
    <div class="empty"></div>
</body>

</html>

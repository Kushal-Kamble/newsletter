<?php
require_once __DIR__ . '/../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>YourBrand — Newsletter</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= htmlspecialchars($BASE_URL . '/assets/css/styles.css') ?>">
</head>
<body>
<?php include __DIR__ . '/../inc/header.php'; ?>

<section class="hero bg-light">
  <div class="container">
    <h1 class="display-5 fw-bold">Weekly tech & AI updates</h1>
    <p class="lead">Curated AI tools, short reads, and product updates.</p>
    <div class="mt-3">
      <button class="btn btn-primary btn-lg me-2" data-bs-toggle="modal" data-bs-target="#aiToolsModal">New AI Tools — This Week</button>
      <a href="#trending" class="btn btn-outline-primary btn-lg">Trending Technology</a>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card p-4 newsletter-preview">
          <h3>Feature: AI Tool of the Week</h3>
          <p>Short explainer and why it's useful.</p>
          <img src="<?= htmlspecialchars($BASE_URL . '/assets/images/banner.jpg') ?>" class="img-fluid rounded mb-3" alt="banner">
          <a href="#" class="btn btn-primary">Read Full Story</a>
        </div>

        <div id="trending" class="mt-4">
          <h4 class="mt-4">🔥 Trending Technology</h4>
          <ul class="list-group mt-2">
            <li class="list-group-item">Generative AI — multimodal models</li>
            <li class="list-group-item">TinyML on edge devices</li>
            <li class="list-group-item">LLM optimization techniques</li>
            <li class="list-group-item">AR for collaboration</li>
          </ul>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card p-3">
          <h5>Why subscribe?</h5>
          <p class="small">Short, practical, curated. No spam.</p>
          <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#subscribeModal">Subscribe — Free</button>
        </div>

        <div class="card p-3 mt-3">
          <h6>Newsletter preview</h6>
          <p class="small text-muted">Image, short text and CTA</p>
          <img src="<?= htmlspecialchars($BASE_URL . '/assets/images/banner.jpg') ?>" class="img-fluid rounded" alt="preview">
        </div>
      </div>
    </div>
  </div>

  <!-- AI Spotlight Section -->
<section class="container bg-white rounded shadow p-4 border border-light mb-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center gap-2">
      <div class="bg-primary bg-opacity-10 p-2 rounded">
        <i class="bi bi-cpu text-primary fs-4"></i> <!-- Bootstrap Icon -->
      </div>
      <h2 class="h4 fw-bold text-dark mb-0">AI Spotlight</h2>
    </div>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAiSpotlight">
      Read More <i class="bi bi-arrow-right"></i>
    </button>
  </div>
  <p class="text-muted">
    Discover the latest AI tools that are transforming how we work and create.
  </p>
</section>

<!-- AI Spotlight Modal -->
<div class="modal fade" id="modalAiSpotlight" tabindex="-1" aria-labelledby="modalAiSpotlightLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="modalAiSpotlightLabel">
          <i class="bi bi-robot text-primary me-2"></i> Featured AI Tools This Week
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">

        <!-- Tool 1 -->
        <div class="border rounded p-3 mb-3">
          <h6 class="fw-semibold">1. Claude 3.5 Sonnet</h6>
          <p class="mb-2 text-muted">
            Advanced AI assistant for complex reasoning, coding, and creative tasks.
          </p>
          <span class="badge bg-primary">Text Generation</span>
          <a href="#" class="ms-2 small text-primary text-decoration-none">Try Claude →</a>
        </div>

        <!-- Tool 2 -->
        <div class="border rounded p-3 mb-3">
          <h6 class="fw-semibold">2. Runway ML Gen-3</h6>
          <p class="mb-2 text-muted">
            Create stunning videos from text prompts with generative AI video tech.
          </p>
          <span class="badge bg-purple text-light">Video Generation</span>
          <a href="#" class="ms-2 small text-primary text-decoration-none">Explore Runway →</a>
        </div>

        <!-- Tool 3 -->
        <div class="border rounded p-3">
          <h6 class="fw-semibold">3. Perplexity AI</h6>
          <p class="mb-2 text-muted">
            AI-powered search engine with accurate, real-time answers and cited sources.
          </p>
          <span class="badge bg-success">Research</span>
          <a href="#" class="ms-2 small text-primary text-decoration-none">Search with Perplexity →</a>
        </div>

      </div>
    </div>
  </div>
</div>

</section>

<?php include __DIR__ . '/../inc/footer.php'; ?>

<!-- Subscribe Modal -->
<div class="modal fade" id="subscribeModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content border-0 rounded-3 shadow">
      <div class="modal-header" style="background:var(--brand1)">
        <h5 class="modal-title text-white">Subscribe</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form action="<?= htmlspecialchars($BASE_URL . '/public/subscribe.php') ?>" method="post">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" />
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" required class="form-control" />
          </div>
          <button class="btn btn-primary w-100">Subscribe</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- AI Tools Modal -->
<div class="modal fade" id="aiToolsModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 rounded-3 shadow">
      <div class="modal-header" style="background:var(--accent);">
        <h5 class="modal-title text-white">New AI Tools — This Week</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <h6>Tool A</h6>
            <p>Short description + why it's useful.</p>
            <a href="#" class="small">Read more →</a>
          </div>
          <div class="col-md-6">
            <h6>Tool B</h6>
            <p>Another short description.</p>
            <a href="#" class="small">Read more →</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

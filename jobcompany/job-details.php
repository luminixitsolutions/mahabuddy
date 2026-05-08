<?php include 'header.php'; ?>

<style>
/* This page only: remove extra top gap under fixed header (JS sometimes sets padding-top on main) */
body.theme-maha main.maha-main {
  padding-top: 0 !important;
  min-height: 0;
}
</style>

<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$missing = false;
$result = null;
if ($id < 1) {
  $missing = true;
} else {
  $sql = "SELECT tp.*, td.Name AS Category, tu.CompName, tcm.Name AS JobTypeName, tu.Photo AS CompLogo, tu.Photo2 AS CompBanner, tu.Address AS CompAddress
          FROM tbl_post_jobs tp
          LEFT JOIN tbl_category td ON td.id = tp.CatId
          LEFT JOIN tbl_users tu ON tu.id = tp.CompId
          LEFT JOIN tbl_common_master tcm ON tcm.id = tp.JobType
          WHERE tp.id = '" . $conn->real_escape_string((string) $id) . "'";
  $result = getRecord($sql);
  if (!$result || !isset($result['id'])) {
    $missing = true;
  }
}

?>

        <div class="main-container container top-20 maha-page maha-page--job-detail pb-5<?php echo ($id === 55) ? ' maha-job-detail-pt-header' : ''; ?>">
<?php if ($missing) { ?>
            <div class="maha-page-header maha-page-header--solo">
                <div>
                    <h1 class="maha-page-title">Job not found</h1>
                    <p class="maha-page-sub">This listing may have been removed.</p>
                </div>
            </div>
            <div class="card maha-form-card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <p class="text-secondary mb-3">We couldn&apos;t load this job.</p>
                    <a href="jobs.php" class="btn btn-default btn-lg rounded-3">Back to jobs</a>
                </div>
            </div>
<?php } else {
  $bannerSrc = ($result['CompBanner'] === '' || $result['CompBanner'] === null)
    ? 'assets/img/news1.jpg'
    : '../uploads/' . htmlspecialchars($result['CompBanner']);
  $logoSrc = ($result['CompLogo'] === '' || $result['CompLogo'] === null)
    ? 'comp_logo.jpg'
    : '../uploads/' . htmlspecialchars($result['CompLogo']);
  $statusOn = isset($result['Status']) && (string) $result['Status'] === '1';
  $freshLabel = '';
  if (isset($result['FreshExp'])) {
    if ((string) $result['FreshExp'] === '1') {
      $freshLabel = 'Fresher';
    } elseif ((string) $result['FreshExp'] === '2') {
      $freshLabel = 'Experience';
    }
  }
?>
            <!-- Hero -->
            <div class="maha-job-detail-hero-wrap mb-3">
                <div class="maha-job-detail-hero">
                    <div class="maha-job-detail-hero-bg">
                        <img src="<?php echo $bannerSrc; ?>" alt="" loading="lazy">
                    </div>
                    <div class="maha-job-detail-hero-overlay"></div>
                    <div class="maha-job-detail-hero-inner">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="maha-job-detail-badge"><?php echo $statusOn ? 'Active' : 'Inactive'; ?></span>
                            <button type="button" class="btn btn-light btn-sm rounded-circle shadow-sm maha-job-share" data-share-title="<?php echo htmlspecialchars($result['Title'], ENT_QUOTES, 'UTF-8'); ?>" onclick="(function(b){var t=b.getAttribute('data-share-title')||document.title;if(navigator.share){navigator.share({title:document.title,text:t,url:window.location.href}).catch(function(){});}else{navigator.clipboard.writeText(window.location.href);if(typeof toastr!=='undefined')toastr.info('Link copied');}})(this)" aria-label="Share">
                                <i class="bi bi-share"></i>
                            </button>
                        </div>
                        <h1 class="maha-job-detail-title"><?php echo htmlspecialchars($result['Title']); ?></h1>
                        <p class="maha-job-detail-cat"><?php echo htmlspecialchars($result['Category'] ?? ''); ?></p>
                        <div class="d-flex align-items-center gap-2 mt-3">
                            <figure class="maha-job-detail-logo mb-0">
                                <img src="<?php echo $logoSrc; ?>" alt="">
                            </figure>
                            <div class="small text-white text-opacity-90">
                                <div class="fw-semibold"><?php echo htmlspecialchars($result['JobTypeName'] ?? ''); ?></div>
                                <div class="opacity-75"><i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($result['JobLocation'] ?? ''); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Skills -->
            <div class="card maha-job-detail-card mb-3">
                <div class="card-body">
                    <h2 class="maha-job-detail-h2">Skills</h2>
                    <div class="d-flex flex-wrap gap-2">
<?php
  $SkillId = $result['SkillId'];
  $query = "SELECT * FROM tbl_other_skills WHERE Status='1'";
  if ($SkillId != '') {
    $query .= ' AND id IN (' . $SkillId . ')';
  }
  $row2 = getList($query);
  foreach ($row2 as $result2) {
?>
                        <span class="maha-skill-pill"><?php echo htmlspecialchars($result2['Name']); ?></span>
<?php } ?>
                    </div>
                </div>
            </div>

            <!-- Quick info -->
            <div class="card maha-job-detail-card mb-3">
                <div class="card-body">
                    <h2 class="maha-job-detail-h2">Quick info</h2>
                    <dl class="maha-job-dl mb-0">
                        <div>
                            <dt>Salary</dt>
                            <dd>&#8377;<?php echo htmlspecialchars((string) $result['MinSalary']); ?> – &#8377;<?php echo htmlspecialchars((string) $result['MaxSalary']); ?> <span class="text-muted">/ mo</span></dd>
                        </div>
                        <div>
                            <dt>Experience</dt>
                            <dd><?php echo htmlspecialchars($result['Experience'] ?? ''); ?></dd>
                        </div>
<?php if ($freshLabel !== '') { ?>
                        <div>
                            <dt>Level</dt>
                            <dd><?php echo htmlspecialchars($freshLabel); ?></dd>
                        </div>
<?php } ?>
                        <div>
                            <dt>Education</dt>
                            <dd><?php echo htmlspecialchars($result['Education'] ?? ''); ?></dd>
                        </div>
                        <div>
                            <dt>Vacancies</dt>
                            <dd><?php echo htmlspecialchars((string) ($result['Vaccancy'] ?? '')); ?></dd>
                        </div>
<?php if (!empty($result['CompAddress'])) { ?>
                        <div>
                            <dt>Address</dt>
                            <dd><?php echo nl2br(htmlspecialchars($result['CompAddress'])); ?></dd>
                        </div>
<?php } ?>
                    </dl>
                </div>
            </div>

<?php if (!empty($result['JobMap'])) { ?>
            <div class="card maha-job-detail-card mb-3">
                <div class="card-body">
                    <h2 class="maha-job-detail-h2">Location</h2>
                    <div class="maha-job-map-embed ratio ratio-4x3 rounded-3 overflow-hidden bg-light">
                        <?php echo $result['JobMap']; ?>
                    </div>
                </div>
            </div>
<?php } ?>

            <!-- Description -->
            <div class="card maha-job-detail-card mb-3">
                <div class="card-body maha-job-detail-prose">
                    <h2 class="maha-job-detail-h2">Job description</h2>
                    <div class="maha-job-html text-secondary">
                        <?php echo $result['Details']; ?>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="row g-2 mb-2">
                <div class="col-6">
                    <a href="jobs.php" class="btn btn-outline-secondary btn-lg w-100 rounded-3 fw-semibold">Back</a>
                </div>
                <div class="col-6">
                    <a href="post-job.php?id=<?php echo (int) $result['id']; ?>" class="btn btn-default btn-lg w-100 text-white rounded-3 fw-semibold shadow-sm">Edit</a>
                </div>
            </div>
            <p class="text-center small text-muted mb-0">Manage listings from <a href="jobs.php" class="text-decoration-none">All jobs</a>.</p>

<?php } ?>
        </div>

    </main>
    <!-- Page ends -->

<?php include 'footer.php'; ?>

    <!-- Required jquery and libraries -->
    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/color-scheme.js"></script>

    <script src="assets/js/pwa-services.js"></script>

    <script src="assets/js/app.js"></script>
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
</body>

</html>

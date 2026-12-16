<?php
require_once __DIR__ . '/functions.php'; verify_csrf();
if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='apply') {
    require_login(); if (($_SESSION['role']??'')!=='student') { flash('Only student accounts can apply for jobs.','error'); redirect('jobs.php'); }
    $jobId=(int)($_POST['job_id']??0);
    try { $stmt=$pdo->prepare('INSERT INTO applications (student_id,job_id,status) VALUES (?,?,"Pending")'); $stmt->execute([(int)$_SESSION['user_id'],$jobId]); flash('Application submitted successfully.'); }
    catch (PDOException $e) { if ($e->getCode()==='23000') flash('You have already applied for this job.','error'); else throw $e; }
    redirect('jobs.php');
}
$q=trim((string)($_GET['q']??''));
$sql='SELECT j.*'.(!empty($_SESSION['user_id'])?' ,a.status AS application_status':'').' FROM jobs j';
if (!empty($_SESSION['user_id']) && ($_SESSION['role']??'')==='student') $sql.=' LEFT JOIN applications a ON a.job_id=j.id AND a.student_id='.(int)$_SESSION['user_id'];
$params=[]; if ($q!=='') { $sql.=' WHERE j.title LIKE ? OR j.company LIKE ?'; $params=['%'.$q.'%','%'.$q.'%']; }
$sql.=' ORDER BY j.id DESC'; $stmt=$pdo->prepare($sql); $stmt->execute($params); $jobs=$stmt->fetchAll();
layout_header('Browse jobs'); ?>
<section class="page-intro"><span class="eyebrow">FIND YOUR FIT</span><h1>Explore opportunities</h1><p>Discover roles from employers looking for your next big idea.</p></section>
<form class="search-form" method="get"><input aria-label="Search jobs" type="search" name="q" placeholder="Search by job title or company" value="<?= e($q) ?>"><button class="button primary" type="submit">Search jobs</button><?php if ($q!==''): ?><a class="button secondary" href="jobs.php">Clear</a><?php endif; ?></form>
<div class="job-list"><?php if (!$jobs): ?><div class="empty-state">No matching jobs found. Try another search.</div><?php endif; ?><?php foreach ($jobs as $job): ?><article class="job-card job-row"><div class="company-icon"><?= e(strtoupper(substr($job['company'],0,1))) ?></div><div class="job-detail"><div class="job-meta"><?= e($job['company']) ?> <span>·</span> <?= e($job['location']) ?></div><h2><?= e($job['title']) ?></h2><p><?= nl2br(e($job['description'])) ?></p><div class="job-bottom"><span class="salary"><?= e($job['salary']) ?></span><?php if (isset($job['application_status']) && $job['application_status']): ?><span class="status <?= strtolower(e($job['application_status'])) ?>">Applied · <?= e($job['application_status']) ?></span><?php elseif (($_SESSION['role']??'')==='student'): ?><form method="post" class="inline-form"><?php csrf_field(); ?><input type="hidden" name="action" value="apply"><input type="hidden" name="job_id" value="<?= (int)$job['id'] ?>"><button class="button primary small" type="submit">Apply now</button></form><?php elseif (empty($_SESSION['user_id'])): ?><a class="button primary small" href="login.php">Log in to apply</a><?php endif; ?></div></div></article><?php endforeach; ?></div>
<?php layout_footer(); ?>

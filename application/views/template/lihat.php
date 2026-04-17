<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow">
<div class="card-body">

<?php if($ext == 'pdf'): ?>

    <iframe src="<?= $file ?>" width="100%" height="600px"></iframe>

<?php elseif(in_array($ext, ['doc','docx'])): ?>

    <iframe 
        src="https://docs.google.com/gview?url=<?= $file ?>&embedded=true" 
        width="100%" 
        height="600px">
    </iframe>

<?php else: ?>

    <p>Preview tidak tersedia</p>

<?php endif; ?>

<br><br>

<a href="<?= site_url('template') ?>" class="btn btn-secondary">
    Kembali
</a>

</div>
</div>

</div>
<h2>Daftar Course</h2>
<ul>
<?php foreach ($courses as $c): ?>
    <li>
        <?= esc($c['course_name']) ?> (<?= esc($c['credits']) ?> sks)
        <a href="<?= site_url('user/enroll/'.$c['course_id']) ?>">Ambil</a>
    </li>
<?php endforeach ?>
</ul>

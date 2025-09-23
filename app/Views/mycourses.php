<h2>Course Saya</h2>
<ul>
        <?php if (session()->getFlashdata('success')): ?>
        <div style="background:green; color:white; padding:10px; margin:10px 0; border-radius:5px; text-align:center;">
            <?= session()->getFlashdata('success') ?>
        </div>
        <?php endif; ?>
<?php foreach ($mycourses as $c): ?>
    <li>
        <?= esc($c['course_name']) ?> - <?= esc($c['credits']) ?> sks 
        (Enroll: <?= esc($c['enroll_date']) ?>)
    </li>
<?php endforeach ?>
</ul>
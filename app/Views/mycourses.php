<h2>Course Saya</h2>
<ul>
<?php foreach ($mycourses as $c): ?>
    <li>
        <?= esc($c['course_name']) ?> - <?= esc($c['credits']) ?> sks 
        (Enroll: <?= esc($c['enroll_date']) ?>)
    </li>
<?php endforeach ?>
</ul>
<h2>Daftar Course</h2>

<form method="post" action="<?= site_url('user/enrollMultiple') ?>">
    <?php if (session()->getFlashdata('error')): ?>
        <div style="background:red; color:white; padding:10px; margin:10px 0; border-radius:5px; text-align:center;">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    <ul>
    <?php foreach ($courses as $c): ?>
        <li>
            <input type="checkbox" name="courses[]" value="<?= esc($c['course_id']) ?>" class="course-check" data-credits="<?= esc($c['credits']) ?>">
            <?= esc($c['course_name']) ?> (<?= esc($c['credits']) ?> sks)
        </li>
    <?php endforeach ?>
    </ul>

    <p>Total SKS dipilih: <span id="total-credits">0</span></p>

    <button type="submit" style="background:#28a745; color:#fff; border:none; padding:10px 20px; border-radius:6px; cursor:pointer; font-style:bold;">Ambil Course</button>
</form>

<script>
    const checkboxes = document.querySelectorAll('.course-check');
    const totalSpan = document.getElementById('total-credits');

    checkboxes.forEach(cb => 
    {
        cb.addEventListener('change', () => 
        {
            let total = 0;
            checkboxes.forEach(c => 
            {
                if (c.checked) {
                    total += parseInt(c.dataset.credits);
                }
            });
            totalSpan.textContent = total;
        });
    });
</script>


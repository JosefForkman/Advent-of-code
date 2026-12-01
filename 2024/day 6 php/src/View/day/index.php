<?php
$fils = scandir('src/View/day/');
$fils = array_diff($fils, ['.', '..', 'index.php', 'index.html']);
?>
<ul>
    <?php
    foreach ($fils as $file) {
        $filePath = 'src/View/day/'.$file;
        $fileName = pathinfo($file, PATHINFO_FILENAME);
        if (is_dir($filePath)) {
            ?>
            <li>
                <a href="/day/<?php echo $fileName; ?>">Day <?php echo $fileName; ?></a>
            </li>
        <?php
        } else {
            ?>
            <li>
                <a href="/day/<?php echo $fileName; ?>">Day <?php echo $fileName; ?></a>
            </li>
    <?php

        }
    }
?>
</ul>
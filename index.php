<?php
// index.php
include 'includes/header.php';
?>

<section class="welcome-section">
    <h2>Vítejte na studijním portálu</h2>
    <p>Zde naleznete vypracované maturitní okruhy, návody a materiály pro úspěšné složení zkoušky z předmětu <strong>Software a webové aplikace</strong>.</p>
</section>

<h2 class="section-title">Seznam vypracovaných okruhů</h2>

<div class="topics-grid">
    <?php
    $topics = [
        13 => ['title' => 'Historie a nové trendy v IT', 'description' => 'Vývoj informačních technologií a současné trendy.'],
        14 => ['title' => 'Hardware', 'description' => 'Základní parametry osobních počítačů a hardware.'],
        15 => ['title' => 'Software', 'description' => 'Rozdělení, kategorie a licence softwaru.'],
        16 => ['title' => 'Operační systém', 'description' => 'Správa a ovládání operačního systému.'],
        17 => ['title' => 'Bezpečnost a zálohování', 'description' => 'Bezpečnost počítačů a zálohování dat.'],
        18 => ['title' => 'Internet a jeho služby', 'description' => 'TCP/IP, IP adresy, WWW, prohlížeče a služby internetu.'],
        19 => ['title' => 'Práce s textovým editorem', 'description' => 'Základy a pokročilé funkce textových editorů.'],
        20 => ['title' => 'Práce s tabulkovým procesorem', 'description' => 'Tabulkové procesory a práce s daty.'],
        21 => ['title' => 'Práce v prezentačním programu', 'description' => 'Tvorba a práce s prezentacemi.'],
        22 => ['title' => 'Práce v databázovém programu', 'description' => 'Databázové programy a správa dat.'],
        23 => ['title' => 'Webové stránky - HTML a CSS', 'description' => 'Tvorba webových stránek pomocí HTML a CSS.'],
        24 => ['title' => 'Dynamické webové stránky', 'description' => 'PHP, JavaScript a dynamické webové stránky.'],
        25 => ['title' => 'Návrh databází', 'description' => 'Návrh a modelování databází.'],
        26 => ['title' => 'Projektové řízení', 'description' => 'Metody a principy projektového řízení.'],
    ];

    foreach ($topics as $number => $topic) {
        $filePath = "okruhy/tema{$number}.php";
        $fileFullPath = __DIR__ . "/okruhy/tema{$number}.php";
        
        if (file_exists($fileFullPath)) {
            echo '<a href="' . $filePath . '" class="topic-card">';
        } else {
            echo '<div class="topic-card unavailable">';
        }
        
        echo '<h3>' . $number . '. ' . $topic['title'] . '</h3>';
        echo '<p>' . $topic['description'] . '</p>';
        
        if (!file_exists($fileFullPath)) {
            echo '</div>';
        } else {
            echo '</a>';
        }
    }
    ?>
</div>

<?php
include 'includes/footer.php';
?>
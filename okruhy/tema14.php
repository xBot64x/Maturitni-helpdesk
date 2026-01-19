<?php
// tema14.php
include '../includes/header.php';
?>

<h2 class="section-title">14. Hardware - Základní parametry osobních počítačů a hardware</h2>

<div class="topic-content">
    <h3>Co je to hardware</h3>
    <p>Hardware je fyzická část výpočetní techniky – veškeré elektronické a mechanické komponenty počítače. Opakem je software, který hardware řídí. Do hardwaru patří procesory, paměti, disky, základní desky, grafické karty, zdroje, chladicí systémy a vstupní/výstupní zařízení.</p>
</div>

<div class="topic-content">
    <h3>Základní součásti osobního počítače</h3>
    
    <h4>Procesor (CPU)</h4>
    <p>CPU (Central Processing Unit) je "mozek" počítače. Provádí výpočty, logické operace a řídí chod celého systému.</p>
    <h5><strong>Parametry:</strong></h5>
    <ul>
        <li>Počet jader (např. 4, 6, 8, 16)</li>
        <li>Frekvence (GHz)</li>
        <li>Cache (L1/L2/L3)</li>
        <li>TDP (tepelný výkon)</li>
        <li>Architektura (x86-64, ARM)</li>
    </ul>

    <h4>Operační paměť (RAM)</h4>
    <p>RAM ukládá data a instrukce, se kterými počítač aktuálně pracuje.</p>
    <h5><strong>Parametry:</strong></h5>
    <ul>
        <li>Kapacita (GB)</li>
        <li>Frekvence (MHz)</li>
        <li>Typ (DDR3, DDR4, DDR5)</li>
        <li>Latence (CL)</li>
    </ul>

    <h4>Datová úložiště (HDD, SSD, NVMe)</h4>
    <p>Slouží k trvalému ukládání dat.</p>
    <h5><strong>Parametry:</strong></h5>
    <ul>
        <li>Typ: HDD (mechanický), SSD (elektronický), NVMe (velmi rychlý SSD)</li>
        <li>Kapacita (GB – TB)</li>
        <li>Přenosová rychlost (MB/s)</li>
        <li>Typ paměti u SSD (TLC, QLC)</li>
    </ul>
    <p><strong>Poznámka:</strong> NVMe SSD disky jsou dnes nejrychlejší a používají PCIe sběrnici.</p>

    <h4>Základní deska (motherboard)</h4>
    <p>Propojuje všechny komponenty počítače.</p>
    <h5><strong>Parametry:</strong></h5>
    <ul>
        <li>Socket procesoru (např. AM5, LGA1700)</li>
        <li>Čipová sada</li>
        <li>Formát (ATX, mATX, ITX)</li>
        <li>Počet slotů pro RAM</li>
        <li>Počet M.2 / PCIe slotů</li>
    </ul>

    <h4>Grafická karta (GPU)</h4>
    <p>Zpracovává grafiku, hry, video a 3D obsah.</p>
    <h5><strong>Parametry:</strong></h5>
    <ul>
        <li>Kapacita VRAM (GB)</li>
        <li>Typ paměti (GDDR6, GDDR6X)</li>
        <li>Takt jádra</li>
        <li>Počet shaderů / CUDA jader</li>
        <li>Typ sběrnice (PCIe x16)</li>
    </ul>

    <h4>Napájecí zdroj (PSU)</h4>
    <p>Zajišťuje bezpečné napájení komponent.</p>
    <h5><strong>Parametry:</strong></h5>
    <ul>
        <li>Výkon (W)</li>
        <li>Certifikace (80+ Bronze, Gold, Platinum)</li>
        <li>Modulární/pevná kabeláž</li>
    </ul>

    <h4>Chlazení</h4>
    <p>Vzrůstající výkon vyžaduje efektivní chlazení.</p>
    <h5><strong>Typy:</strong></h5>
    <ul>
        <li>Vzduchové chladiče (ventilátory)</li>
        <li>Vodní chlazení (AIO nebo custom loop)</li>
    </ul>
</div>

<div class="topic-content">
    <h3>Další důležité parametry počítače</h3>
    
    <h4>Sběrnice</h4>
    <p>Propojovací cesty mezi komponentami:</p>
    <ul>
        <li>PCI Express (PCIe 3.0/4.0/5.0)</li>
        <li>SATA (pro HDD/SSD)</li>
        <li>USB 2.0 / 3.0 / 3.2 / USB-C</li>
    </ul>

    <h4>Taktovací frekvence</h4>
    <p>Udává rychlost CPU nebo RAM → vyšší hodnoty = vyšší výkon.</p>

    <h4>Teploty a TDP</h4>
    <p>TDP určuje, jaké chlazení je potřebné a kolik tepla komponenta vyprodukuje.</p>

    <h4>Spotřeba a účinnost</h4>
    <p>Výkonnější komponenty mívají vyšší spotřebu – důležité při výběru zdroje.</p>
</div>

<div class="topic-content">
    <h3>Praktická část – Ukázky kódu</h3>
    
    <h4>Ukázka příkazu ve Windows PowerShellu – zjištění informací o disku</h4>
    <code style="background-color: #f4f4f4; padding: 10px; display: block; margin: 10px 0; border-radius: 5px;">
        Get-PhysicalDisk | Select MediaType, Size, CanPool
    </code>

    <h4>Ukázka příkazu na zobrazení CPU</h4>
    <code style="background-color: #f4f4f4; padding: 10px; display: block; margin: 10px 0; border-radius: 5px;">
        Get-WmiObject Win32_Processor | Select-Object Name, NumberOfCores, MaxClockSpeed
    </code>
</div>

<div class="topic-content">
    <h3>Diagramy a schémata</h3>
    
    <h4>Blokové schéma počítače</h4>
    <ul>
        <li>CPU propojená přes sběrnici s RAM</li>
        <li>SSD/HDD jako úložiště</li>
        <li>GPU připojená přes PCIe</li>
        <li>Základní deska jako centrální prvek</li>
    </ul>

    <h4>Jednoduchý ERD model skladu počítačových komponent</h4>
    <ul>
        <li>Tabulka Procesory (ID, název, jádra, frekvence)</li>
        <li>Tabulka Grafické karty (ID, název, VRAM, výrobce)</li>
        <li>Tabulka Zdroje (ID, výkon, certifikace)</li>
    </ul>
</div>

<div class="topic-content">
    <h3>Postup – Jak vybrat vhodný počítač podle parametrů</h3>
    <ol>
        <li><strong>Určit účel počítače</strong> – kancelář, hraní her, střih videa, programování.</li>
        <li><strong>Procesor</strong> – min. 4 jádra kancelář, 6–8 jáder hry, 12+ jáder profi využití.</li>
        <li><strong>RAM</strong> – 8 GB (minimum), 16 GB (ideál), 32+ GB (náročné úlohy).</li>
        <li><strong>Disk</strong> – NVMe SSD pro systém, HDD jen jako doplněk pro velká data.</li>
        <li><strong>Grafická karta</strong> – integrovaná pro kancelář, dedikovaná pro hry a grafiku.</li>
        <li><strong>Zdroj</strong> – kvalitní 80+ Gold, výkon s rezervou cca 20 %.</li>
        <li><strong>Chlazení a airflow</strong> – správně umístěné ventilátory, kvalitní pasta.</li>
    </ol>
</div>

<?php
include '../includes/footer.php';
?>

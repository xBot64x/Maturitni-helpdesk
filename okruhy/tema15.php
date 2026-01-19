<?php
// tema15.php
include '../includes/header.php';
?>


<h2 class="section-title">15. Software - Rozdělení, kategorie a licence softwaru</h2>
<div class="topic-content">
    <h3>Co je software</h3>
    <p>Software je soubor instrukcí, programů a dat, které umožňují počítači nebo jinému zařízení vykonávat určité úlohy. Na rozdíl od hardwaru, který představuje fyzické části počítače, je software nehmotný a tvoří logickou část systému.</p>

    <h3>Rozdělení softwaru</h3>
    
    <h4>Podle účelu:</h4>
    <ul>
        <li><strong>Systémový software</strong> – Zajišťuje chod počítače a hardware. Patří sem operační systémy, ovladače zařízení nebo nástroje pro správu systému.</li>
        <li><strong>Aplikační software</strong> – Programy určené pro uživatele k plnění konkrétních úkolů, například kancelářské balíky, prohlížeče či multimediální aplikace.</li>
        <li><strong>Vývojový software</strong> – Nástroje pro programátory, které slouží k tvorbě, testování a správě programů, například vývojová prostředí (IDE) nebo překladače.</li>
    </ul>

    <h4>Podle platformy:</h4>
    <ul>
        <li><strong>Desktopový software</strong> – Programy instalované přímo v počítači, které běží na konkrétním operačním systému (Windows, macOS, Linux).</li>
        <li><strong>Cloudový software</strong> – Aplikace, které běží na vzdálených serverech a používají se přes internet, často přes webové rozhraní.</li>
        <li><strong>Webový software</strong> – Software fungující přímo v internetovém prohlížeči bez nutnosti instalace.</li>
        <li><strong>Mobilní software</strong> – Aplikace navržené pro chytré telefony a tablety, optimalizované pro mobilní operační systémy jako Android nebo iOS.</li>
    </ul>
</div>
<div class="topic-content">
    <h3>Co je licence softwaru</h3>
    <p>Licence softwaru je právní ujednání určující, jak se smí software používat, jak se nesmí používat, zda je ho možné kopírovat, upravovat a sdílet, na kolika zařízeních jej lze provozovat a zda je zdarma, placený, otevřený nebo uzavřený.</p>

    <h3>Typy licencí</h3>
    <ul>
        <li><strong>Open source</strong> – Software s otevřeným zdrojovým kódem, který může kdokoli studovat, upravovat a dále šířit. (Linux, Firefox)</li>
        <li><strong>Proprietární</strong> – Uzavřený software, jehož zdrojový kód není dostupný a uživatelé jej mohou používat jen podle licenčních podmínek. (Windows, Microsoft Office)</li>
        <li><strong>Freeware</strong> – Software dostupný zdarma, ale bez možnosti měnit zdrojový kód; často má omezené funkce nebo obsahuje reklamy. (VLC Media Player, Skype)</li>
        <li><strong>Shareware</strong> – Software poskytovaný k vyzkoušení zdarma, ale po určité době nebo rozsahu funkcí je třeba zaplatit. (WinRAR, Total Commander)</li>
        <li><strong>Komerční software</strong> – Placený software určený k prodeji, často s profesionální podporou a pravidelnými aktualizacemi. (Adobe Photoshop, AutoCAD)</li>
    </ul>
    <h3>Ukázky licencí a jejich použití</h3>
    <ul>
        <li><strong>MIT Licence</strong> – Volná licence umožňující úpravy a komerční použití.</li>
        <li><strong>GNU GPL</strong> – Copyleft licence vyžadující zachování stejné licence pro odvozené projekty.</li>
        <li><strong>Proprietární licence</strong> – Omezují použití, například pouze na jeden počítač.</li>
    </ul>
</div>
<div class="topic-content"> 
    <h3>Příklady softwaru podle kategorií</h3>
    <table border="1" style="width: 100%; border-collapse: collapse; margin: 15px 0;">
        <tr style="background-color: var(--primary-color); color: white;">
            <th style="padding: 10px; text-align: left;">TYP SOFTWARU</th>
            <th style="padding: 10px; text-align: left;">NÁZEV</th>
            <th style="padding: 10px; text-align: left;">LICENCE</th>
            <th style="padding: 10px; text-align: left;">POPIS</th>
        </tr>
        <tr>
            <td style="padding: 10px;">Systémový</td>
            <td style="padding: 10px;">Windows 11</td>
            <td style="padding: 10px;">Proprietární</td>
            <td style="padding: 10px;">Komerční operační systém od Microsoftu</td>
        </tr>
        <tr>
            <td style="padding: 10px;">Systémový</td>
            <td style="padding: 10px;">Linux (Ubuntu)</td>
            <td style="padding: 10px;">Open Source (GPL)</td>
            <td style="padding: 10px;">Volně dostupný operační systém</td>
        </tr>
        <tr>
            <td style="padding: 10px;">Aplikační</td>
            <td style="padding: 10px;">Microsoft Word</td>
            <td style="padding: 10px;">Komerční (subscription)</td>
            <td style="padding: 10px;">Textový procesor</td>
        </tr>
        <tr>
            <td style="padding: 10px;">Aplikační</td>
            <td style="padding: 10px;">LibreOffice Writer</td>
            <td style="padding: 10px;">Open Source (MPL)</td>
            <td style="padding: 10px;">Alternativa k Wordu</td>
        </tr>
        <tr>
            <td style="padding: 10px;">Vývojový</td>
            <td style="padding: 10px;">Visual Studio Code</td>
            <td style="padding: 10px;">Freeware (části open source)</td>
            <td style="padding: 10px;">Editor pro programátory</td>
        </tr>
    </table>
</div>

<div class="topic-content">

    <h3>Zdroje</h3>
    <ul>
        <li><a href="https://www.techopedia.com/definition/4356/software" target="_blank">Techopedia – Definition of Software</a></li>
        <li><a href="https://en.wikipedia.org/wiki/System_software" target="_blank">Wikipedia – System software</a></li>
        <li><a href="https://www.techopedia.com/definition/4224/application-software" target="_blank">Techopedia – Application Software</a></li>
        <li><a href="https://www.geeksforgeeks.org/computer-science-fundamentals/software-and-its-types/" target="_blank">GeeksforGeeks – Software and its types</a></li>
        <li><a href="https://snyk.io/articles/navigating-software-license/" target="_blank">Snyk.io – Navigating Software Licenses</a></li>
        <li><a href="https://clickup.com/blog/types-of-software-licenses/" target="_blank">ClickUp – Types of Software Licenses</a></li>
        <li><a href="https://www.indeed.com/career-advice/career-development/types-of-software-license" target="_blank">Indeed.com – Types of Software License</a></li>
        <li><a href="https://en.wikipedia.org/wiki/GNU_General_Public_License" target="_blank">Wikipedia – GNU General Public License</a></li>
        <li><a href="https://en.wikipedia.org/wiki/MIT_License" target="_blank">Wikipedia – MIT License</a></li>
</div>
    </ul>
</div>

<a href="../index.php" class="back-link">← Zpět na hlavní stránku</a>


<?php
include '../includes/footer.php';
?>

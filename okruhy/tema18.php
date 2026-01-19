<?php
// tema18.php
include '../includes/header.php';
?>

<h2 class="section-title">18. Internet a jeho služby</h2>

<div class="topic-content">
    <h3>Internet</h3>
    <ul>
        <li>Celosvětový systém propojených počítačových sítí („síť sítí"), ve kterých mezi sebou počítače komunikují pomocí protokolů <strong>TCP/IP</strong></li>
        <li>Všem uživatelům umožňuje vyměňovat vzájemně data nahráváním a stáhnutím dat</li>
    </ul>

    <h3>Historie</h3>
    <ul>
        <li><strong>60. léta</strong> – ARPANET (USA): první síť vojenských univerzitních uzlů, fungovala na principu paketového přenosu</li>
        <li><strong>70. léta</strong> – Vznik TCP/IP (Vinton Cerf, Robert Kahn), standardizace komunikace mezi sítěmi</li>
        <li><strong>1989</strong> – Vznik WWW (Tim Berners-Lee, CERN)</li>
        <li><strong>90. léta</strong> – Masové rozšíření internetu mezi veřejností</li>
        <li><strong>Dnes</strong> – Miliardy zařízení, mobilní internet, IoT, cloud, streaming</li>
    </ul>
</div>
<div class="topic-content">
    <h3>IP adresa</h3>
    <ul>
        <li><strong>IP</strong> = Internet Protocol</li>
        <li>Číslo označující počítač v síti nebo lokální sít v Internetu</li>
        <li>Může být <strong>veřejná</strong> (viditelná na internetu) nebo <strong>privátní</strong> (v lokální síti)</li>
    </ul>

    <h4>IPv4</h4>
    <ul>
        <li>Nejpoužívanější, hlavně v lokálních sítích</li>
        <li>32 bitová adresa zapsaná dekadicky po oktetech (po osmi bitech)</li>
        <li>Příklad: <code>192.168.0.1</code></li>
        <li>Celkem cca 4,3 miliardy adres – dnes nedostatek</li>
        <li>Řeší se použitím IPv6 nebo NAT (překlad IPv4 na privátní adresy)</li>
    </ul>

    <h4>IPv6</h4>
    <ul>
        <li>Kvůli nedostatku IPv4 adres se nahrazují IPv6</li>
        <li>128 bitová adresa zapsaná hexadecimálně</li>
        <li>Příklad: <code>2001:0db8:85a3:0000:0000:8a2e:0370:7334</code></li>
    </ul>
</div>

<div class="topic-content">
    <h3>WWW – World Wide Web</h3>
    <ul>
        <li>Systém webových stránek propojených odkazy</li>
        <li>Přístup přes protokoly <strong>HTTP</strong> a <strong>HTTPS</strong> (zabezpečené šifrování)</li>
        <li>Web tvoří:
            <ul>
                <li>Webové servery</li>
                <li>Webové prohlížeče</li>
                <li>HTML dokumenty</li>
                <li>Multimediální obsah</li>
            </ul>
        </li>
    </ul>

    <h3>Prohlížeč</h3>
    <ul>
        <li>Aplikace umožňující zobrazovat a načítat webové stránky</li>
        <li>Prohlížeč interpretuje HTML, CSS a JavaScript</li>
        <li>Příklady:
            <ul>
                <li>Google Chrome</li>
                <li>Mozilla Firefox</li>
                <li>Microsoft Edge</li>
                <li>Safari</li>
            </ul>
        </li>
    </ul>
</div>

<div class="topic-content">
    <h3>Služby internetu</h3>
    <ul>
        <li><strong>WWW</strong> – Webové stránky, články, aplikace</li>
        <li><strong>Chat</strong> – Komunikace v reálném čase (Messenger, Discord)</li>
        <li><strong>Video</strong> – YouTube, videoplatfomy</li>
        <li><strong>Hudba</strong> – Spotify, Apple Music</li>
        <li><strong>Email</strong> – Elektronická pošta, využívá POP3, IMAP</li>
        <li><strong>E-shopy</strong> – Nákup zboží online</li>
        <li><strong>Cloud</strong> – Online úložiště (Google Drive, OneDrive)</li>
        <li><strong>VoIP</strong> – Internetové telefonování (Skype, Teams, WhatsApp)</li>
    </ul>
</div>
<div class="topic-content">
    <h3>Zdroje</h3>
    <ul>
        <li><a href="https://www.maturita.digitalwizard.cz/okruhy/20-sluzby-internetu/" target="_blank">maturita.digitalwizard.cz</a></li>
        <li><a href="https://wikisofia.cz/wiki/Internet" target="_blank">wikisofia.cz</a></li>
        <li><a href="http://maturita-vyt.buchtic.net/15.php" target="_blank">maturita-vyt.buchtic.net</a></li>
    </ul>
</div>

<a href="../index.php" class="back-link">← Zpět na hlavní stránku</a>

<?php
include '../includes/footer.php';
?>

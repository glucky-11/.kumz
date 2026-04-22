<?php
session_start();
require_once 'config.php';
$page_title = 'Раскрытие информации';
require_once 'header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Раскрытие информации</h1>
    </div>
</div>

<section class="disclosure-content">
    <div class="container">
        
        <div class="disclosure-card">
            <h2>Информация об Обществе</h2>
            <div class="disclosure-grid">
                <div class="info-row">
                    <div class="info-label">Полное наименование эмитента:</div>
                    <div class="info-value">Публичное акционерное общество «Каменск-Уральский металлургический завод»</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Сокращенное наименование эмитента:</div>
                    <div class="info-value">ПАО «КУМЗ»</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Юридический адрес:</div>
                    <div class="info-value">623405, Свердловская область, г. Каменск-Уральский, ул. Заводская, 5</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Дата государственной регистрации:</div>
                    <div class="info-value">30 ноября 1992 года</div>
                </div>
                <div class="info-row">
                    <div class="info-label">ОГРН:</div>
                    <div class="info-value">1026600930707</div>
                </div>
            </div>
        </div>
        
        <div class="disclosure-card">
            <h2>Для акционеров</h2>
            <div class="disclosure-grid">
                <div class="info-row">
                    <div class="info-label">Уставный капитал:</div>
                    <div class="info-value">10 694 595,50 рублей</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Обыкновенные акции:</div>
                    <div class="info-value">21 039 063 шт., номиналом 50 копеек</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Привилегированные акции:</div>
                    <div class="info-value">350 128 шт., номиналом 50 копеек</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Реестродержатель:</div>
                    <div class="info-value">ЗАО «Профессиональный регистрационный центр»</div>
                </div>
            </div>
        </div>
        
        <div class="disclosure-card">
    <h2>Документы и отчётность</h2>
    <div class="docs-list">
        <a href="uploads/godovoy_otchet_2023.pdf" class="doc-link" download>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display:inline;vertical-align:middle;margin-right:8px;">
                <path d="M12 3v12m0 0-3-3m3 3 3-3M5 17v2a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-2"/>
            </svg>
            Годовой отчет за 2023 год (PDF)
        </a>
        <a href="uploads/buhgalterskaya_otchetnost.pdf" class="doc-link" download>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display:inline;vertical-align:middle;margin-right:8px;">
                <path d="M12 3v12m0 0-3-3m3 3 3-3M5 17v2a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-2"/>
            </svg>
            Бухгалтерская отчетность (РСБУ) (PDF)
        </a>
        <a href="uploads/spisok_affilirovannyh_lits.pdf" class="doc-link" download>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display:inline;vertical-align:middle;margin-right:8px;">
                <path d="M12 3v12m0 0-3-3m3 3 3-3M5 17v2a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-2"/>
            </svg>
            Список аффилированных лиц (PDF)
        </a>
        <a href="uploads/ustav_kumz.pdf" class="doc-link" download>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display:inline;vertical-align:middle;margin-right:8px;">
                <path d="M12 3v12m0 0-3-3m3 3 3-3M5 17v2a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-2"/>
            </svg>
            Устав ПАО «КУМЗ» (PDF)
        </a>
    </div>
</div>
        
    </div>
</section>


<?php require_once 'footer.php'; ?>
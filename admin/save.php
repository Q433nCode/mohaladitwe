<?php
require dirname(__DIR__) . '/includes/site.php'; require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: dashboard.php'); exit; }
verify_csrf();
$action = (string)($_POST['action'] ?? '');
try {
    if ($action === 'announcement') {
        $titleEn = trim((string)($_POST['title_en'] ?? '')); $titleSt = trim((string)($_POST['title_st'] ?? ''));
        $contentEn = trim((string)($_POST['content_en'] ?? '')); $contentSt = trim((string)($_POST['content_st'] ?? ''));
        if ($titleEn === '' || $titleSt === '' || $contentEn === '' || $contentSt === '') throw new RuntimeException('Add the headline and message in both English and Sesotho.');
        $image = save_upload('image', ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'], 8*1024*1024);
        $items = read_items('announcements.json'); array_unshift($items, ['title_en'=>$titleEn,'title_st'=>$titleSt,'content_en'=>$contentEn,'content_st'=>$contentSt,'image'=>$image,'created_at'=>date(DATE_ATOM)]);
        if (!write_items('announcements.json',$items)) throw new RuntimeException('Could not save the announcement. Check that storage is writable.');
        $_SESSION['flash'] = 'Announcement published.';
    } elseif ($action === 'photo') {
        $image = save_upload('image', ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'], 8*1024*1024);
        if (!$image) throw new RuntimeException('Choose a photo from your device.');
        $items = read_items('photos.json'); array_unshift($items, ['image'=>$image,'caption_en'=>trim((string)($_POST['caption_en'] ?? '')),'caption_st'=>trim((string)($_POST['caption_st'] ?? '')),'created_at'=>date(DATE_ATOM)]);
        if (!write_items('photos.json',$items)) throw new RuntimeException('Could not save the photo. Check that storage is writable.');
        $_SESSION['flash'] = 'Photo added to the gallery.';
    } elseif ($action === 'notice') {
        $titleEn = trim((string)($_POST['title_en'] ?? '')); $titleSt = trim((string)($_POST['title_st'] ?? ''));
        if ($titleEn === '' || $titleSt === '') throw new RuntimeException('Add the document name in both English and Sesotho.');
        $file = save_upload('document', ['application/pdf'=>'pdf','application/msword'=>'doc','application/vnd.openxmlformats-officedocument.wordprocessingml.document'=>'docx','application/vnd.ms-excel'=>'xls','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'=>'xlsx'], 12*1024*1024);
        if (!$file) throw new RuntimeException('Choose a document to upload.');
        $items = read_items('notices.json'); array_unshift($items, ['title_en'=>$titleEn,'title_st'=>$titleSt,'file'=>$file,'created_at'=>date(DATE_ATOM)]);
        if (!write_items('notices.json',$items)) throw new RuntimeException('Could not save the notice. Check that storage is writable.');
        $_SESSION['flash'] = 'Form or notice published.';
    } else throw new RuntimeException('Choose an update type and try again.');
} catch (Throwable $e) { $_SESSION['flash'] = $e->getMessage(); }
header('Location: dashboard.php'); exit;

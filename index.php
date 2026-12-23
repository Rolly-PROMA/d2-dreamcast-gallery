<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Ustawienia kodowania
header('Content-Type: text/html; charset=utf-8');

// Konfiguracja
define('UPLOAD_DIR', 'uploads/');
define('GALLERY_DIR', 'gallery/');
define('THUMBNAIL_WIDTH', 300);
define('DB_FILE', 'gallery_data.json');

// Inicjalizacja
if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
if (!is_dir(GALLERY_DIR)) mkdir(GALLERY_DIR, 0755, true);

// Tłumaczenia
$translations = array(
    'pl' => array(
        'title' => 'D2 DREAMCAST GALLERY | Horror RPG Archive',
        'subtitle' => 'Zarchiwizowane wspomnienia z Alaski • Laura Parton • Pliki VMS/VMI',
        'username' => 'Twój pseudonim:',
        'username_placeholder' => 'Wprowadź swój pseudonim',
        'email' => 'Email (opcjonalnie, dla Gravatar):',
        'email_placeholder' => 'Wprowadź email dla awatara',
        'file_label' => 'Plik VMS/VMI (lub oba):',
        'file_input_label' => 'Wybierz pliki',
        'no_file_selected' => 'Nie wybrano pliku',
        'comment' => 'Komentarz:',
        'comment_placeholder' => 'Dodaj komentarz do zdjęcia...',
        'upload_btn' => 'WYŚLIJ DO ARCHIWUM',
        'gallery_title' => 'Archiwum Zdjęć',
        'all_users' => 'Wszyscy użytkownicy',
        'empty_gallery' => 'Archiwum jest puste',
        'empty_message' => 'Dodaj pierwsze zdjęcie używając formularza powyżej!',
        'user' => '',
        'comment_icon' => '💬',
        'no_comment' => 'Brak komentarza',
        'date' => '📅',
        'time' => '🕒',
        'likes' => '❤️',
        'upload_success' => 'Zdjęcie dodane do archiwum!',
        'upload_error' => 'Błąd przesyłania pliku',
        'file_type_error' => 'Dopuszczalne tylko pliki VMS i VMI',
        'file_save_error' => 'Błąd zapisu pliku',
        'no_jpeg_error' => 'Nie znaleziono obrazu JPEG w pliku',
        'vmi_info' => 'Informacje z VMI:',
        'vmi_description' => 'Opis:',
        'change_lang' => 'Change language',
        'extract_description' => 'Oto amatorski projekt dla konsoli SEGA Dreamcast, który wyodrębnia i archiwizuje zdjęcia z kultowego horroru z elementami RPG pt. D2. Hit autorstwa nieżyjącego już Kenji Eno. System automatycznie sparuje pliki VMS i VMI z karty pamięci VMU, generując obrazy JPG z metadanymi i możliwością polubień. Jeśli posiadasz konto na portalu Gravatar - pobierze Twoje zdjęcie.',
        'file_selection_hint' => 'Możesz wybrać plik VMS, VMI lub oba naraz. System automatycznie je sparuje.',
        'select_files' => 'Wybierz pliki',
        'contact' => 'Kontakt',
        'like' => 'Polub',
        'unlike' => 'Usuń like',
        'you_liked' => 'Polubione',
        'welcome_title' => 'Z ARCHIWUM D2',
        'welcome_subtitle' => '1999 x KENJI ENO x WARP x SEGA-SKY',
        'stats_images' => 'Zdjęć w archiwum',
        'stats_users' => 'Użytkowników',
        'stats_likes' => 'Łączna ilość polubień',
        'warning_message' => 'OSTRZEŻENIE: Materiały mogą zawierać treści grozy',
        'nav_home' => 'Strona Główna',
        'nav_gallery' => 'Archiwum',
        'nav_upload' => 'Dodaj Zdjęcie',
        'nav_about' => 'O Projekcie',
        'contact_title' => 'Kontakt',
        'contact_description' => 'Masz pytania dotyczące portalu czy kanału na YouTube? Interesuje Cię reklama? Chcesz współtworzyć stronę? Napisz do nas!',
        'contact_forum' => 'Forum:',
        'contact_forum_text' => 'Zajrzyj i dołącz do naszej społeczności!',
        'contact_about' => 'O redakcji portalu:',
        'contact_about_text' => 'Kliknij po więcej informacji',
        'contact_email' => 'E-mail:',
        'contact_support' => 'Wspieraj portal na:',
        'sega_sky_title' => 'SEGA-SKY',
        'sega_sky_subtitle' => 'Niebo dla fanów konsol Dreamcast i Saturn od 2005 roku'
    ),
    'en' => array(
        'title' => 'D2 DREAMCAST GALLERY | Horror RPG Archive',
        'subtitle' => 'Archived memories from Alaska • Laura Parton • VMS/VMI Files',
        'username' => 'Your nickname:',
        'username_placeholder' => 'Enter your nickname',
        'email' => 'Email (optional, for Gravatar):',
        'email_placeholder' => 'Enter email for avatar',
        'file_label' => 'VMS/VMI File (or both):',
        'file_input_label' => 'Select files',
        'no_file_selected' => 'No file selected',
        'comment' => 'Comment:',
        'comment_placeholder' => 'Add a comment to the photo...',
        'upload_btn' => 'UPLOAD TO ARCHIVE',
        'gallery_title' => 'Photo Archive',
        'all_users' => 'All users',
        'empty_gallery' => 'Archive is empty',
        'empty_message' => 'Add first photo using the form above!',
        'user' => '',
        'comment_icon' => '💬',
        'no_comment' => 'No comment',
        'date' => '📅',
        'time' => '🕒',
        'likes' => '❤️',
        'upload_success' => 'Photo added to archive!',
        'upload_error' => 'File upload error',
        'file_type_error' => 'Only VMS and VMI files allowed',
        'file_save_error' => 'File save error',
        'no_jpeg_error' => 'JPEG image not found in file',
        'vmi_info' => 'VMI Info:',
        'vmi_description' => 'Description:',
        'change_lang' => 'Zmień język',
        'extract_description' => 'This is an amateur project for the SEGA Dreamcast console that extracts and archives photos from the cult horror game with RPG elements called D2. A hit by the late Kenji Eno. The system automatically pairs VMS and VMI files from the VMU memory card, generating JPG images with metadata and like functionality. If you have a Gravatar account, it will fetch your photo.',
        'file_selection_hint' => 'You can select VMS file, VMI file, or both at once. System will automatically pair them.',
        'select_files' => 'Select files',
        'contact' => 'Contact',
        'like' => 'Like',
        'unlike' => 'Unlike',
        'you_liked' => 'Liked',
        'welcome_title' => 'FROM D2 ARCHIVES',
        'welcome_subtitle' => '1999 x KENJI ENO x WARP x SEGA-SKY',
        'stats_images' => 'Images in archive',
        'stats_users' => 'Users',
        'stats_likes' => 'Total likes count',
        'warning_message' => 'WARNING: Materials may contain horror content',
        'nav_home' => 'Home',
        'nav_gallery' => 'Archive',
        'nav_upload' => 'Add Photo',
        'nav_about' => 'About',
        'contact_title' => 'Contact',
        'contact_description' => 'Do you have questions about the portal or YouTube channel? Interested in advertising? Want to co-create the site? Write to us!',
        'contact_forum' => 'Forum:',
        'contact_forum_text' => 'Visit and join our community!',
        'contact_about' => 'About the portal editorial:',
        'contact_about_text' => 'Click for more information',
        'contact_email' => 'E-mail:',
        'contact_support' => 'Support the portal at:',
        'sega_sky_title' => 'SEGA-SKY',
        'sega_sky_subtitle' => 'Heaven for Dreamcast and Saturn fans since 2005'
    )
);

// Wybór języka
$lang = isset($_GET['lang']) && $_GET['lang'] === 'en' ? 'en' : 'pl';
$t = $translations[$lang];

class DreamcastGallery {
    private $db = array();
    
    public function __construct() {
        $this->loadDatabase();
    }
    
    private function loadDatabase() {
        if (file_exists(DB_FILE)) {
            $data = file_get_contents(DB_FILE);
            $this->db = json_decode($data, true);
            if (!is_array($this->db)) {
                $this->db = array();
            }
        }
    }
    
    private function saveDatabase() {
        $json_data = json_encode($this->db, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents(DB_FILE, $json_data);
    }
    
    // Pobierz IP użytkownika
    private function getUserIP() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }
    
    // Funkcja do generowania URL Gravatar
    public function getGravatarUrl($email, $size = 40) {
        if (empty($email)) {
            return $this->getDefaultAvatar();
        }
        
        $email_hash = md5(strtolower(trim($email)));
        return "https://www.gravatar.com/avatar/{$email_hash}?s={$size}&d=identicon&r=g";
    }
    
    // Funkcja do pobrania profilu Gravatar
    public function getGravatarProfileUrl($email) {
        if (empty($email)) {
            return null;
        }
        
        $email_hash = md5(strtolower(trim($email)));
        return "https://gravatar.com/{$email_hash}?utm_source=hovercard";
    }
    
    // Domyślny avatar - użyj podanego linku
    private function getDefaultAvatar() {
        return "http://www.sega.c0.pl/dc/uploads/D2/Rolly_D2______.gif";
    }
    
    // Obsługa like'ów
    public function handleLike($imageId) {
        $userIP = $this->getUserIP();
        
        foreach ($this->db as &$item) {
            if ($item['id'] === $imageId) {
                if (!isset($item['likes'])) {
                    $item['likes'] = array();
                }
                
                $userLiked = in_array($userIP, $item['likes']);
                
                if ($userLiked) {
                    $item['likes'] = array_diff($item['likes'], array($userIP));
                } else {
                    $item['likes'][] = $userIP;
                }
                
                $this->saveDatabase();
                return !$userLiked;
            }
        }
        return false;
    }
    
    // Sprawdź czy użytkownik polubił zdjęcie
    public function hasUserLiked($imageId) {
        $userIP = $this->getUserIP();
        
        foreach ($this->db as $item) {
            if ($item['id'] === $imageId && isset($item['likes'])) {
                return in_array($userIP, $item['likes']);
            }
        }
        return false;
    }
    
    // Pobierz liczbę like'ów dla pojedynczego zdjęcia
    public function getLikesCount($imageId) {
        foreach ($this->db as $item) {
            if ($item['id'] === $imageId && isset($item['likes'])) {
                return count($item['likes']);
            }
        }
        return 0;
    }
    
    // Pobierz łączną liczbę like'ów wszystkich zdjęć
    public function getTotalLikesCount() {
        $totalLikes = 0;
        foreach ($this->db as $item) {
            if (isset($item['likes'])) {
                $totalLikes += count($item['likes']);
            }
        }
        return $totalLikes;
    }
    
    // Pobierz rekord polubień
    public function getMostLikesRecord() {
        $maxLikes = 0;
        $mostLikedImage = null;
        
        foreach ($this->db as $item) {
            $likesCount = $this->getLikesCount($item['id']);
            if ($likesCount > $maxLikes) {
                $maxLikes = $likesCount;
                $mostLikedImage = $item;
            }
        }
        
        return array(
            'count' => $maxLikes,
            'image' => $mostLikedImage
        );
    }
    
    public function processUpload($files, $username, $email, $comment, $translations) {
        $result = array('success' => false, 'message' => '');
        
        if (!is_array($files) || empty($files['name'][0])) {
            $result['message'] = $translations['upload_error'];
            return $result;
        }
        
        $uploadedFiles = array();
        $vmiData = null;
        
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }
            
            $filename = strtolower($files['name'][$i]);
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            
            if ($extension === 'vmi' || $extension === 'vms') {
                $uploadPath = UPLOAD_DIR . uniqid() . '_' . $filename;
                if (move_uploaded_file($files['tmp_name'][$i], $uploadPath)) {
                    $uploadedFiles[$extension] = array(
                        'path' => $uploadPath,
                        'filename' => $filename
                    );
                    
                    if ($extension === 'vmi') {
                        $vmiData = $this->parseVmiFile($uploadPath);
                    }
                }
            }
        }
        
        if (!isset($uploadedFiles['vms'])) {
            $result['message'] = $translations['no_jpeg_error'];
            return $result;
        }
        
        if (!$vmiData && isset($uploadedFiles['vms'])) {
            $vmsFilename = $uploadedFiles['vms']['filename'];
            $vmiPath = $this->findCorrespondingVmi($vmsFilename);
            if ($vmiPath) {
                $vmiData = $this->parseVmiFile($vmiPath);
            }
        }
        
        $jpgData = $this->extractJpegFromVms($uploadedFiles['vms']['path']);
        
        if (!$jpgData) {
            $result['message'] = $translations['no_jpeg_error'];
            return $result;
        }
        
        $imageId = uniqid();
        $this->saveImageWithThumbnail($jpgData, $imageId);
        $this->saveMetadata($imageId, $username, $email, $comment, $vmiData);
        
        $result['success'] = true;
        $result['message'] = $translations['upload_success'];
        $result['imageId'] = $imageId;
        
        return $result;
    }
    
    private function parseVmiFile($vmiPath) {
        $data = file_get_contents($vmiPath);
        $vmiInfo = array();
        
        $lines = explode("\n", $data);
        
        foreach ($lines as $line) {
            $line = trim($line);
            
            if (preg_match('/^([^:]+):\s*(.+)$/', $line, $matches)) {
                $key = trim($matches[1]);
                $value = trim($matches[2]);
                
                switch ($key) {
                    case 'description':
                        $vmiInfo['description'] = $value;
                        break;
                    case 'creation_date':
                        $vmiInfo['creation_date'] = $value;
                        break;
                    case 'filename':
                        $vmiInfo['filename'] = $value;
                        break;
                    case 'file_size':
                        $vmiInfo['file_size'] = $value;
                        break;
                }
            }
        }
        
        if (empty($vmiInfo)) {
            if (preg_match('/<description>(.*?)<\/description>/is', $data, $matches)) {
                $vmiInfo['description'] = trim($matches[1]);
            }
            if (preg_match('/<creation_date>(.*?)<\/creation_date>/is', $data, $matches)) {
                $vmiInfo['creation_date'] = trim($matches[1]);
            }
        }
        
        return $vmiInfo;
    }
    
    private function findCorrespondingVmi($vmsFilename) {
        $base = pathinfo($vmsFilename, PATHINFO_FILENAME);
        
        $vmiFiles = glob(UPLOAD_DIR . '*' . $base . '*.vmi');
        if ($vmiFiles) {
            return $vmiFiles[0];
        }
        
        $vmiFiles = glob($base . '*.vmi');
        if ($vmiFiles) {
            return $vmiFiles[0];
        }
        
        return null;
    }
    
    private function extractJpegFromVms($vmsPath) {
        $vmsData = file_get_contents($vmsPath);
        $jpegStart = strpos($vmsData, "\xFF\xD8");
        
        if ($jpegStart === false) {
            return null;
        }
        
        $jpegEnd = strpos($vmsData, "\xFF\xD9", $jpegStart);
        
        if ($jpegEnd === false) {
            return null;
        }
        
        return substr($vmsData, $jpegStart, ($jpegEnd - $jpegStart) + 2);
    }
    
    private function saveImageWithThumbnail($jpgData, $imageId) {
        $mainPath = GALLERY_DIR . $imageId . '.jpg';
        $thumbPath = GALLERY_DIR . $imageId . '_thumb.jpg';
        
        if (!file_put_contents($mainPath, $jpgData)) {
            return false;
        }
        
        if (function_exists('imagecreatefromstring')) {
            $image = @imagecreatefromstring($jpgData);
            
            if ($image !== false) {
                $width = imagesx($image);
                $height = imagesy($image);
                
                $newWidth = THUMBNAIL_WIDTH;
                $newHeight = intval($height * $newWidth / $width);
                
                $thumb = imagecreatetruecolor($newWidth, $newHeight);
                imagecopyresampled($thumb, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                imagejpeg($thumb, $thumbPath, 85);
                
                imagedestroy($image);
                imagedestroy($thumb);
            }
        }
        
        return true;
    }
    
    private function saveMetadata($imageId, $username, $email, $comment, $vmiData) {
        $metadata = array(
            'id' => $imageId,
            'username' => $username,
            'email' => $email,
            'comment' => $comment,
            'timestamp' => time(),
            'vmi_data' => $vmiData,
            'date_added' => date('Y-m-d H:i:s'),
            'likes' => array()
        );
        
        $this->db[] = $metadata;
        $this->saveDatabase();
    }
    
    public function getGallery($filterUser = null) {
        $gallery = $this->db;
        
        if ($filterUser) {
            $filteredGallery = array();
            foreach ($gallery as $item) {
                if (strtolower($item['username']) === strtolower($filterUser)) {
                    $filteredGallery[] = $item;
                }
            }
            $gallery = $filteredGallery;
        }
        
        return array_reverse($gallery);
    }
    
    public function getUsers() {
        $users = array();
        foreach ($this->db as $item) {
            $users[$item['username']] = $item['username'];
        }
        return array_keys($users);
    }
    
    public function getStats() {
        $totalImages = count($this->db);
        $users = $this->getUsers();
        $totalUsers = count($users);
        $totalLikes = $this->getTotalLikesCount();
        
        return array(
            'images' => $totalImages,
            'users' => $totalUsers,
            'total_likes' => $totalLikes
        );
    }
}

// Obsługa formularza
$gallery = new DreamcastGallery();
$message = '';
$messageType = '';

// Obsługa like'ów
if (isset($_POST['action']) && $_POST['action'] === 'like') {
    $imageId = isset($_POST['image_id']) ? $_POST['image_id'] : '';
    if ($imageId) {
        $result = $gallery->handleLike($imageId);
        $userFilter = isset($_GET['user']) ? '&user=' . $_GET['user'] : '';
        $langParam = isset($_GET['lang']) ? '&lang=' . $_GET['lang'] : '';
        header('Location: ?' . $userFilter . $langParam);
        exit;
    }
}

$action = isset($_POST['action']) ? $_POST['action'] : '';
if ($action === 'upload') {
    $username = isset($_POST['username']) ? $_POST['username'] : 'Anonim';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $comment = isset($_POST['comment']) ? $_POST['comment'] : '';
    
    $result = $gallery->processUpload($_FILES['dreamcast_files'], $username, $email, $comment, $t);
    
    $message = $result['message'];
    $messageType = $result['success'] ? 'success' : 'error';
}

// Pobierz galerię
$filterUser = isset($_GET['user']) ? $_GET['user'] : null;
$galleryData = $gallery->getGallery($filterUser);
$users = $gallery->getUsers();
$stats = $gallery->getStats();

// SEO i meta dane
$site_title = "D2 Dreamcast Gallery | SEGA-SKY Archive";
$site_description = "Archiwum zdjęć z kultowego horroru RPG D2 na SEGA Dreamcast. Wyodrębnij i udostępniaj zdjęcia z plików VMS/VMI z karty pamięci VMU.";
$site_url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$site_image = "http://www.sega.c0.pl/rpgexe_pliki/logo_segasky_pl.png";

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" prefix="og: http://ogp.me/ns#">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_title; ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo $site_description; ?>">
    <meta name="keywords" content="SEGA Dreamcast, D2, Kenji Eno, WARP, horror RPG, VMU, VMS, VMI, archiwum zdjęć, SEGA-SKY">
    <meta name="author" content="SEGA-SKY">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $site_url; ?>">
    <meta property="og:title" content="<?php echo $site_title; ?>">
    <meta property="og:description" content="<?php echo $site_description; ?>">
    <meta property="og:image" content="<?php echo $site_image; ?>">
    <meta property="og:site_name" content="SEGA-SKY">
    <meta property="og:locale" content="<?php echo $lang === 'pl' ? 'pl_PL' : 'en_US'; ?>">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo $site_url; ?>">
    <meta property="twitter:title" content="<?php echo $site_title; ?>">
    <meta property="twitter:description" content="<?php echo $site_description; ?>">
    <meta property="twitter:image" content="<?php echo $site_image; ?>">
    <meta property="twitter:site" content="@SEGA_SKY">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo $site_url; ?>">
    
    <!-- Alternate Languages -->
    <link rel="alternate" hreflang="pl" href="?lang=pl">
    <link rel="alternate" hreflang="en" href="?lang=en">
    <link rel="alternate" hreflang="x-default" href="<?php echo $site_url; ?>">
    
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Source+Code+Pro:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebApplication",
        "name": "<?php echo $site_title; ?>",
        "description": "<?php echo $site_description; ?>",
        "url": "<?php echo $site_url; ?>",
        "applicationCategory": "MultimediaApplication",
        "operatingSystem": "Web Browser",
        "permissions": "requires VMS/VMI file upload",
        "author": {
            "@type": "Organization",
            "name": "SEGA-SKY",
            "url": "http://sega.c0.pl"
        },
        "datePublished": "2024-01-01",
        "softwareVersion": "1.0"
    }
    </script>
    
    <style>
        :root {
            --blood: #8B0000;
            --blood-dark: #5A0000;
            --blood-light: #A52A2A;
            --snow: #F8F8FF;
            --ice: #E6F3FF;
            --winter-dark: #1A2A3A;
            --winter-darker: #0A1A2A;
            --metal: #708090;
            --rust: #B7410E;
            --zombie: #556B2F;
            --success: #4bd435;
            --success-dark: #27ae60;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Source Code Pro', monospace;
            background: linear-gradient(135deg, var(--winter-darker) 0%, var(--winter-dark) 100%);
            color: var(--snow);
            line-height: 1.6;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(139, 0, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(85, 107, 47, 0.1) 0%, transparent 50%),
                linear-gradient(45deg, transparent 48%, rgba(240, 248, 255, 0.03) 50%, transparent 52%);
            background-size: 300px 300px, 400px 400px, 60px 60px;
            pointer-events: none;
            z-index: -1;
        }
        
        .glitch-container {
            position: relative;
            min-height: 100vh;
        }
        
        .scanlines {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, 
                transparent 50%, 
                rgba(0, 0, 0, 0.1) 51%);
            background-size: 100% 4px;
            pointer-events: none;
            z-index: 999;
            opacity: 0.3;
        }
        
        /* Nowy Header z gradientami */
        .main-header {
            background: linear-gradient(135deg, 
                rgba(10, 26, 42, 0.95) 0%, 
                rgba(26, 42, 58, 0.9) 100%);
            border-bottom: 3px solid var(--blood);
            padding: 2rem 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(217, 34, 51, 0.1);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            text-align: center;
            position: relative;
        }
        
        .warning-banner {
            background: linear-gradient(135deg, var(--blood), var(--blood-dark));
            color: var(--snow);
            padding: 0.8rem;
            text-align: center;
            font-size: 0.9rem;
            border-bottom: 1px solid var(--rust);
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0,0,0,0.5);
        }
        
        .title-glitch {
            font-family: 'Cinzel', serif;
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--snow);
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 0.5rem;
            position: relative;
            text-shadow: 
                2px 2px 0px var(--blood),
                4px 4px 0px rgba(139, 0, 0, 0.3);
            animation: glitch-text 5s infinite;
        }

        .subtitle {
            font-size: 1.2rem;
            color: var(--ice);
            margin-bottom: 2rem;
            font-weight: 300;
            letter-spacing: 1px;
        }

        .stats-container {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
            background: rgba(139, 0, 0, 0.2);
            padding: 1rem 1.2rem;
            border-radius: 10px;
            border: 1px solid var(--blood);
            min-width: 140px;
            flex: 1;
            max-width: 200px;
        }

        .stat-number {
            font-family: 'Cinzel', serif;
            font-size: 2.2rem;
            color: var(--blood);
            font-weight: 700;
            display: block;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            line-height: 1;
            margin-bottom: 0.3rem;
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--ice);
            text-transform: uppercase;
            letter-spacing: 1px;
            line-height: 1.2;
        }

        /* Nowa Nawigacja z gradientami */
        .main-nav {
            background: linear-gradient(135deg, rgba(10, 26, 42, 0.95), rgba(26, 42, 58, 0.9));
            border-bottom: 2px solid var(--blood);
            padding: 1rem 0;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.2);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: center;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .nav-link {
            color: var(--ice);
            text-decoration: none;
            padding: 0.7rem 1.2rem;
            border: 2px solid transparent;
            border-radius: 20px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
            background: rgba(139, 0, 0, 0.1);
            font-weight: 600;
            white-space: nowrap;
            flex: 1;
            min-width: 120px;
            max-width: 200px;
            text-align: center;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, var(--blood), transparent);
            transition: left 0.5s ease;
        }

        .nav-link:hover::before {
            left: 100%;
        }

        .nav-link:hover {
            color: var(--snow);
            border-color: var(--blood);
            box-shadow: 0 0 15px rgba(139, 0, 0, 0.4);
            transform: translateY(-2px);
        }

        .nav-link.active {
            color: var(--snow);
            border-color: var(--blood);
            background: linear-gradient(135deg, var(--blood), var(--blood-dark));
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.3);
        }

        /* Nowy Main Content */
        .main-content {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* Nowe Sekcje z zaokrągleniami i gradientami */
        .section {
            background: linear-gradient(135deg, rgba(10, 26, 42, 0.8), rgba(26, 42, 58, 0.7));
            border: 2px solid var(--blood);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(5px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--blood), var(--rust), var(--blood));
        }

        .section-title {
            font-family: 'Cinzel', serif;
            font-size: 2rem;
            color: var(--snow);
            margin-bottom: 1.5rem;
            padding-bottom: 0.8rem;
            border-bottom: 2px solid var(--blood);
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .section-title i {
            color: var(--blood);
            font-size: 1.6rem;
        }

        /* Sekcja SEGA-SKY w Kontakt - BEZ OBRAMOWANIA */
        .sega-sky-section {
            text-align: center;
            padding: 2rem;
            margin-bottom: 2rem;
            border: none !important;
            border-radius: 15px;
            background: linear-gradient(135deg, rgba(139, 0, 0, 0.1), rgba(26, 42, 58, 0.8));
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .sega-sky-logo {
            max-width: 300px;
            width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .sega-sky-title {
            font-family: 'Cinzel', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--snow);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 2px 2px 0px var(--blood);
        }

        .sega-sky-subtitle {
            font-size: 1.1rem;
            color: var(--ice);
            font-weight: 300;
            letter-spacing: 1px;
            text-align: center;
            line-height: 1.5;
        }

        /* Nowy Upload Form */
        .upload-form {
            display: grid;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .form-label {
            color: var(--ice);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label i {
            color: var(--blood);
            font-size: 1rem;
        }

        .form-input {
            background: rgba(26, 42, 58, 0.9);
            border: 2px solid var(--metal);
            border-radius: 8px;
            padding: 1rem 1.2rem;
            color: var(--snow);
            font-family: 'Source Code Pro', monospace;
            transition: all 0.3s ease;
            font-size: 1rem;
            width: 100%;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--blood);
            box-shadow: 0 0 15px rgba(139, 0, 0, 0.3);
            transform: translateY(-1px);
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .file-hint {
            font-size: 0.8rem;
            color: var(--metal);
            font-style: italic;
            margin-top: 0.3rem;
        }

        .submit-btn {
            background: linear-gradient(135deg, var(--blood) 0%, var(--blood-dark) 100%);
            color: var(--snow);
            border: none;
            padding: 1.2rem 2rem;
            border-radius: 25px;
            font-family: 'Cinzel', serif;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.3);
            margin-top: 1rem;
            width: 100%;
            max-width: 300px;
            margin-left: auto;
            margin-right: auto;
            display: block;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(139, 0, 0, 0.4);
            background: linear-gradient(135deg, var(--blood-dark), var(--blood));
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        /* Nowe Tabele Galerii */
        .gallery-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
            background: rgba(139, 0, 0, 0.1);
            padding: 1.2rem;
            border-radius: 10px;
            border: 1px solid var(--blood);
        }

        .user-filter select {
            background: rgba(26, 42, 58, 0.9);
            border: 2px solid var(--metal);
            color: var(--snow);
            padding: 0.7rem 1rem;
            border-radius: 8px;
            font-family: 'Source Code Pro', monospace;
            min-width: 180px;
            width: 100%;
            max-width: 250px;
            transition: all 0.3s ease;
        }

        .user-filter select:focus {
            outline: none;
            border-color: var(--blood);
            box-shadow: 0 0 10px rgba(139, 0, 0, 0.3);
        }

        /* Nowa Galeria Grid - poprawki dla miniaturek */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .gallery-item {
            background: linear-gradient(135deg, rgba(26, 42, 58, 0.9), rgba(10, 26, 42, 0.8));
            border: 2px solid var(--metal);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }

        .gallery-item:hover {
            transform: translateY(-8px);
            border-color: var(--blood);
            box-shadow: 0 15px 40px rgba(139, 0, 0, 0.2);
        }

        .gallery-image-container {
            width: 100%;
            height: 200px;
            overflow: hidden;
            position: relative;
            border-bottom: 2px solid var(--metal);
        }

        .gallery-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s ease;
            display: block;
        }

        .gallery-image:hover {
            transform: scale(1.05);
        }

        .gallery-info {
            padding: 1.2rem;
        }

        .gallery-user {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid rgba(112, 128, 144, 0.3);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid var(--blood);
            transition: transform 0.3s ease;
            object-fit: cover;
        }

        .user-avatar:hover {
            transform: scale(1.1);
            border-color: var(--rust);
        }

        .username {
            font-weight: 700;
            color: var(--ice);
            font-size: 1rem;
        }

        .gallery-comment {
            color: var(--snow);
            margin-bottom: 1rem;
            line-height: 1.6;
            min-height: 50px;
            display: flex;
            align-items: flex-start;
            gap: 0.8rem;
            font-size: 0.9rem;
        }

        .gallery-comment i {
            color: var(--blood);
            margin-top: 0.2rem;
            flex-shrink: 0;
        }

        .vmi-info {
            background: rgba(139, 0, 0, 0.15);
            padding: 0.8rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid var(--blood);
            font-size: 0.8rem;
        }

        .vmi-info strong {
            color: var(--ice);
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }

        .gallery-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: var(--metal);
            padding-top: 0.8rem;
            border-top: 1px solid rgba(112, 128, 144, 0.3);
        }

        .like-section {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .like-btn {
            background: linear-gradient(135deg, rgba(139, 0, 0, 0.2), rgba(139, 0, 0, 0.3));
            color: var(--ice);
            border: 2px solid var(--blood);
            padding: 0.4rem 0.8rem;
            border-radius: 15px;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Source Code Pro', monospace;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .like-btn:hover {
            background: linear-gradient(135deg, var(--blood), var(--blood-dark));
            color: var(--snow);
            transform: translateY(-1px);
        }

        .like-btn.liked {
            background: linear-gradient(135deg, var(--blood), var(--blood-dark));
            color: var(--snow);
            box-shadow: 0 2px 10px rgba(139, 0, 0, 0.3);
        }

        .likes-count {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .likes-count i {
            color: var(--blood);
        }

        /* Nowe Message Boxy */
        .message {
            padding: 1rem 1.2rem;
            border-radius: 10px;
            margin: 1.2rem 0;
            text-align: center;
            font-weight: 600;
            font-size: 0.95rem;
            border: 2px solid transparent;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .message.success {
            background: linear-gradient(135deg, rgba(85, 107, 47, 0.3), rgba(75, 212, 53, 0.2));
            color: var(--snow);
            border-color: var(--zombie);
        }

        .message.error {
            background: linear-gradient(135deg, rgba(139, 0, 0, 0.3), rgba(165, 42, 42, 0.2));
            color: var(--snow);
            border-color: var(--blood);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
            color: var(--metal);
            background: rgba(26, 42, 58, 0.5);
            border-radius: 12px;
            border: 2px dashed var(--metal);
        }

        .empty-icon {
            font-size: 3rem;
            margin-bottom: 1.2rem;
            opacity: 0.5;
            color: var(--blood);
        }

        .empty-state h3 {
            color: var(--ice);
            margin-bottom: 0.8rem;
            font-size: 1.3rem;
        }

        .empty-state p {
            font-size: 1rem;
            line-height: 1.6;
        }

        /* Language Switcher */
        .lang-switcher {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
        }

        .lang-btn {
            background: linear-gradient(135deg, rgba(139, 0, 0, 0.2), rgba(139, 0, 0, 0.3));
            color: var(--ice);
            border: 2px solid var(--blood);
            padding: 0.6rem 1rem;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            white-space: nowrap;
        }

        .lang-btn:hover {
            background: linear-gradient(135deg, var(--blood), var(--blood-dark));
            color: var(--snow);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.3);
        }

        /* Nowy Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 26, 42, 0.98);
            z-index: 1000;
            backdrop-filter: blur(10px);
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            max-width: 90%;
            max-height: 90%;
            border: 3px solid var(--blood);
            border-radius: 12px;
            box-shadow: 0 0 60px rgba(139, 0, 0, 0.6);
            animation: scaleIn 0.3s ease;
        }

        .close {
            position: absolute;
            top: 1rem;
            right: 1.5rem;
            color: var(--snow);
            font-size: 2.2rem;
            cursor: pointer;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.8);
            z-index: 1001;
            transition: all 0.3s ease;
            background: rgba(139, 0, 0, 0.7);
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--snow);
        }

        .close:hover {
            color: var(--blood);
            background: var(--snow);
            transform: scale(1.1);
        }

        /* Nowy Footer */
        .main-footer {
            background: linear-gradient(135deg, rgba(10, 26, 42, 0.95), rgba(26, 42, 58, 0.9));
            border-top: 3px solid var(--blood);
            padding: 2rem 0;
            margin-top: 3rem;
            box-shadow: 0 -5px 20px rgba(0,0,0,0.3);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            text-align: center;
            color: var(--metal);
            line-height: 1.6;
        }

        .footer-content p {
            margin-bottom: 0.5rem;
        }

        /* Contact Section Styles */
        .contact-info {
            display: grid;
            gap: 1rem;
            font-size: 1rem;
            line-height: 1.6;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 0.8rem;
            padding: 0.8rem 0;
            border-bottom: 1px solid rgba(112, 128, 144, 0.2);
        }

        .contact-item:last-child {
            border-bottom: none;
        }

        .contact-icon {
            color: var(--blood);
            font-size: 1.2rem;
            margin-top: 0.2rem;
            flex-shrink: 0;
            width: 20px;
            text-align: center;
        }

        .contact-text {
            flex: 1;
        }

        .contact-text a {
            color: var(--ice);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-text a:hover {
            color: var(--snow);
            text-decoration: underline;
        }

        /* Social Icons */
        .social-icons {
            position: fixed;
            top: 50%;
            right: 1rem;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            z-index: 1000;
        }

        .social-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, rgba(26, 42, 58, 0.9), rgba(10, 26, 42, 0.8));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ice);
            font-size: 1.2rem;
            transition: all 0.3s ease;
            border: 2px solid var(--metal);
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .social-icon:hover {
            transform: translateY(-3px) scale(1.1);
            border-color: var(--blood);
            color: var(--snow);
            box-shadow: 0 8px 25px rgba(139, 0, 0, 0.4);
        }

        .social-icon.twitter:hover { background: linear-gradient(135deg, #1DA1F2, #0d8bd9); }
        .social-icon.youtube:hover { background: linear-gradient(135deg, #FF0000, #cc0000); }
        .social-icon.shop:hover { background: linear-gradient(135deg, #FF6B00, #FF4500); }
        .social-icon.website:hover { background: linear-gradient(135deg, var(--blood), var(--blood-dark)); }
        .social-icon.envelope:hover { background: linear-gradient(135deg, var(--success), var(--success-dark)); }

        /* Animations */
        @keyframes glitch-text {
            0%, 100% {
                transform: translateX(0);
                text-shadow: 2px 2px 0px var(--blood), 4px 4px 0px rgba(139, 0, 0, 0.3);
            }
            92% {
                transform: translateX(0);
                text-shadow: 2px 2px 0px var(--blood), 4px 4px 0px rgba(139, 0, 0, 0.3);
            }
            93% {
                transform: translateX(-1px);
                text-shadow: 2px 2px 0px var(--blood), 4px 4px 0px rgba(139, 0, 0, 0.3), 6px 6px 2px rgba(255, 0, 0, 0.5);
            }
            94% {
                transform: translateX(1px);
                text-shadow: 2px 2px 0px var(--blood), 4px 4px 0px rgba(139, 0, 0, 0.3), -6px -6px 2px rgba(0, 255, 255, 0.5);
            }
            95% {
                transform: translateX(0);
                text-shadow: 2px 2px 0px var(--blood), 4px 4px 0px rgba(139, 0, 0, 0.3);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes scaleIn {
            from { 
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.8);
            }
            to { 
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        /* Responsywność - Ulepszenia dla Kontaktu */
        @media (max-width: 768px) {
            .title-glitch {
                font-size: 2.2rem;
            }
            
            .sega-sky-title {
                font-size: 2rem;
            }
            
            .sega-sky-subtitle {
                font-size: 0.9rem;
                text-align: center;
                padding: 0 0.5rem;
            }
            
            .sega-sky-logo {
                max-width: 250px;
            }
            
            .stats-container {
                gap: 1rem;
            }
            
            .stat-item {
                min-width: 110px;
                padding: 0.8rem 0.6rem;
            }
            
            .stat-number {
                font-size: 1.8rem;
            }
            
            .stat-label {
                font-size: 0.75rem;
            }
            
            .nav-container {
                flex-direction: column;
                gap: 0.6rem;
            }
            
            .nav-link {
                width: 100%;
                max-width: none;
                padding: 0.8rem 1rem;
            }
            
            .gallery-grid {
                grid-template-columns: 1fr;
                gap: 1.2rem;
            }
            
            .gallery-controls {
                flex-direction: column;
                align-items: stretch;
                gap: 1rem;
            }
            
            .user-filter select {
                max-width: none;
                width: 100%;
            }
            
            .lang-switcher {
                position: static;
                text-align: center;
                margin-top: 1rem;
            }
            
            .social-icons {
                position: static;
                transform: none;
                flex-direction: row;
                justify-content: center;
                margin: 1.5rem 0;
                gap: 0.8rem;
            }
            
            .main-content {
                padding: 0 0.5rem;
            }
            
            .section {
                padding: 1.5rem;
                margin-bottom: 1.5rem;
            }
            
            .section-title {
                font-size: 1.6rem;
            }
            
            .submit-btn {
                width: 100%;
                max-width: none;
            }
            
            .contact-item {
                flex-direction: column;
                gap: 0.5rem;
                align-items: flex-start;
            }
            
            .contact-icon {
                margin-top: 0;
                align-self: flex-start;
            }
            
            .contact-text {
                width: 100%;
            }
            
            .sega-sky-section {
                padding: 1.5rem;
                margin-bottom: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .title-glitch {
                font-size: 1.8rem;
            }
            
            .sega-sky-title {
                font-size: 1.6rem;
            }
            
            .sega-sky-logo {
                max-width: 200px;
            }
            
            .section-title {
                font-size: 1.4rem;
            }
            
            .stat-number {
                font-size: 1.5rem;
            }
            
            .gallery-image-container {
                height: 180px;
            }
            
            .gallery-item {
                margin: 0;
            }
            
            .main-header {
                padding: 1.5rem 0;
            }
            
            .header-content {
                padding: 0 1rem;
            }
            
            .sega-sky-section {
                padding: 1rem;
            }
            
            .contact-info {
                font-size: 0.9rem;
            }
            
            .contact-item {
                padding: 0.6rem 0;
            }
        }

        @media (max-width: 360px) {
            .sega-sky-title {
                font-size: 1.4rem;
            }
            
            .sega-sky-subtitle {
                font-size: 0.8rem;
            }
            
            .sega-sky-logo {
                max-width: 180px;
            }
            
            .contact-text {
                word-break: break-word;
            }
            
            .contact-text a {
                word-break: break-all;
            }
        }

        /* Additional Effects */
        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .shake {
            animation: shake 0.5s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
    </style>
</head>
<body>
    <div class="glitch-container">
        <div class="scanlines"></div>
        
        <!-- Warning Banner -->
        <div class="warning-banner">
            ⚠️ <?php echo $t['warning_message']; ?>
        </div>

        <!-- Header -->
        <header class="main-header">
            <div class="header-content">
                <h1 class="title-glitch"><?php echo $t['welcome_title']; ?></h1>
                <p class="subtitle"><?php echo $t['welcome_subtitle']; ?></p>
                
                <div class="stats-container">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $stats['images']; ?></span>
                        <span class="stat-label"><?php echo $t['stats_images']; ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $stats['users']; ?></span>
                        <span class="stat-label"><?php echo $t['stats_users']; ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $stats['total_likes']; ?></span>
                        <span class="stat-label"><?php echo $t['stats_likes']; ?></span>
                    </div>
                </div>

                <div class="lang-switcher">
                    <?php if ($lang === 'pl'): ?>
                        <a href="?lang=en<?php echo $filterUser ? '&user=' . urlencode($filterUser) : ''; ?>" class="lang-btn"><?php echo $t['change_lang']; ?></a>
                    <?php else: ?>
                        <a href="?lang=pl<?php echo $filterUser ? '&user=' . urlencode($filterUser) : ''; ?>" class="lang-btn"><?php echo $t['change_lang']; ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <!-- Social Icons -->
        <div class="social-icons">
            <a href="https://twitter.com/SEGA_SKY" class="social-icon twitter" target="_blank" title="Twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="https://www.youtube.com/c/SEGASKYPortal" class="social-icon youtube" target="_blank" title="YouTube">
                <i class="fab fa-youtube"></i>
            </a>
            <a href="http://sega.c0.pl/prostudio_dreamcast_sklep_shop.html" class="social-icon shop" target="_blank" title="Sklep">
                <i class="fas fa-shopping-cart"></i>
            </a>
            <a href="http://sega.c0.pl" class="social-icon website" target="_blank" title="SEGA-SKY">
                <i class="fas fa-globe"></i>
            </a>
            <a href="http://sega.c0.pl/redakcja_team.html" class="social-icon envelope" title="Zespół">
                <i class="fas fa-envelope"></i>
            </a>
        </div>

        <!-- Navigation -->
        <nav class="main-nav">
            <div class="nav-container">
                <a href="#upload" class="nav-link active"><i class="fas fa-upload"></i> <?php echo $t['nav_upload']; ?></a>
                <a href="#gallery" class="nav-link"><i class="fas fa-images"></i> <?php echo $t['nav_gallery']; ?></a>
                <a href="#about" class="nav-link"><i class="fas fa-info-circle"></i> <?php echo $t['nav_about']; ?></a>
                <a href="#contact" class="nav-link"><i class="fas fa-envelope"></i> <?php echo $t['contact']; ?></a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Upload Section -->
            <section id="upload" class="section">
                <h2 class="section-title">
                    <i class="fas fa-upload"></i>
                    <?php echo $t['upload_btn']; ?>
                </h2>
                
                <?php if ($message): ?>
                    <div class="message <?php echo $messageType; ?>">
                        <i class="fas fa-<?php echo $messageType === 'success' ? 'check' : 'times'; ?>-circle"></i>
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data" class="upload-form">
                    <input type="hidden" name="action" value="upload">
                    
                    <div style="display: flex; gap: 1.2rem; flex-wrap: wrap;">
                        <div class="form-group" style="flex: 1; min-width: 250px;">
                            <label class="form-label">
                                <i class="fas fa-user"></i>
                                <?php echo $t['username']; ?>
                            </label>
                            <input type="text" name="username" class="form-input" placeholder="<?php echo $t['username_placeholder']; ?>" required>
                        </div>
                        
                        <div class="form-group" style="flex: 1; min-width: 250px;">
                            <label class="form-label">
                                <i class="fas fa-envelope"></i>
                                <?php echo $t['email']; ?>
                            </label>
                            <input type="email" name="email" class="form-input" placeholder="<?php echo $t['email_placeholder']; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-folder"></i>
                            <?php echo $t['file_label']; ?>
                        </label>
                        <input type="file" name="dreamcast_files[]" class="form-input" accept=".vms,.vmi" multiple required>
                        <div class="file-hint"><?php echo $t['file_selection_hint']; ?></div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-comment"></i>
                            <?php echo $t['comment']; ?>
                        </label>
                        <textarea name="comment" class="form-input form-textarea" placeholder="<?php echo $t['comment_placeholder']; ?>"></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn pulse">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <?php echo $t['upload_btn']; ?>
                    </button>
                </form>
            </section>

            <!-- Gallery Section -->
            <section id="gallery" class="section">
                <div class="gallery-controls">
                    <h2 class="section-title" style="margin: 0; font-size: 1.6rem;">
                        <i class="fas fa-images"></i>
                        <?php echo $t['gallery_title']; ?> (<?php echo count($galleryData); ?>)
                    </h2>
                    
                    <div class="user-filter">
                        <select onchange="window.location.href=this.value ? '?user=' + this.value + '&lang=<?php echo $lang; ?>' : '?lang=<?php echo $lang; ?>'">
                            <option value=""><?php echo $t['all_users']; ?></option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo urlencode($user); ?>" <?php echo $filterUser === $user ? 'selected' : ''; ?>>
                                    <?php echo $user; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <?php if (empty($galleryData)): ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-camera"></i>
                        </div>
                        <h3><?php echo $t['empty_gallery']; ?></h3>
                        <p><?php echo $t['empty_message']; ?></p>
                    </div>
                <?php else: ?>
                    <div class="gallery-grid">
                        <?php foreach ($galleryData as $item): 
                            $gravatarUrl = $gallery->getGravatarProfileUrl(isset($item['email']) ? $item['email'] : '');
                            $avatarUrl = $gallery->getGravatarUrl(isset($item['email']) ? $item['email'] : '');
                            $hasUserLiked = $gallery->hasUserLiked($item['id']);
                            $likesCount = $gallery->getLikesCount($item['id']);
                        ?>
                            <div class="gallery-item">
                                <div class="gallery-image-container">
                                    <img src="<?php echo GALLERY_DIR . $item['id']; ?>_thumb.jpg" 
                                         alt="Zdjęcie z Dreamcast przesłane przez <?php echo $item['username']; ?>" 
                                         class="gallery-image"
                                         onclick="openModal('<?php echo GALLERY_DIR . $item['id']; ?>.jpg')">
                                </div>
                                <div class="gallery-info">
                                    <div class="gallery-user">
                                        <?php if ($gravatarUrl): ?>
                                            <a href="<?php echo $gravatarUrl; ?>" target="_blank" rel="noopener noreferrer">
                                                <img src="<?php echo $avatarUrl; ?>" 
                                                     alt="Avatar użytkownika <?php echo $item['username']; ?>" 
                                                     class="user-avatar">
                                            </a>
                                        <?php else: ?>
                                            <img src="<?php echo $avatarUrl; ?>" 
                                                 alt="Avatar użytkownika <?php echo $item['username']; ?>" 
                                                 class="user-avatar">
                                        <?php endif; ?>
                                        <span class="username"><?php echo $item['username']; ?></span>
                                    </div>
                                    
                                    <div class="gallery-comment">
                                        <i class="fas fa-comment"></i>
                                        <?php echo $item['comment'] ? $item['comment'] : $t['no_comment']; ?>
                                    </div>
                                    
                                    <?php if ($item['vmi_data'] && !empty($item['vmi_data'])): ?>
                                        <div class="vmi-info">
                                            <strong><?php echo $t['vmi_info']; ?></strong>
                                            <?php if (isset($item['vmi_data']['creation_date'])): ?>
                                                <br><i class="fas fa-clock"></i> <?php echo $item['vmi_data']['creation_date']; ?>
                                            <?php endif; ?>
                                            <?php if (isset($item['vmi_data']['description'])): ?>
                                                <br><i class="fas fa-file-alt"></i> <?php echo $item['vmi_data']['description']; ?>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="gallery-meta">
                                        <div class="date-info">
                                            <i class="fas fa-calendar"></i> <?php echo date('d.m.Y H:i', $item['timestamp']); ?>
                                        </div>
                                        <div class="like-section">
                                            <div class="likes-count">
                                                <i class="fas fa-heart"></i> <?php echo $likesCount; ?>
                                            </div>
                                            <form method="post" style="display: inline;">
                                                <input type="hidden" name="action" value="like">
                                                <input type="hidden" name="image_id" value="<?php echo $item['id']; ?>">
                                                <button type="submit" class="like-btn <?php echo $hasUserLiked ? 'liked' : ''; ?>">
                                                    <?php echo $hasUserLiked ? $t['you_liked'] : $t['like']; ?>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- About Section -->
            <section id="about" class="section">
                <h2 class="section-title">
                    <i class="fas fa-info-circle"></i>
                    <?php echo $t['nav_about']; ?>
                </h2>
                <p style="font-size: 1rem; line-height: 1.7; margin-bottom: 1.5rem;"><?php echo $t['extract_description']; ?></p>
            </section>

            <!-- Contact Section - z obramowaniem -->
            <section id="contact" class="section">
                <h2 class="section-title">
                    <i class="fas fa-envelope"></i>
                    <?php echo $t['contact_title']; ?>
                </h2>
                
                <!-- Sekcja SEGA-SKY z logo - BEZ OBRAMOWANIA -->
               <div class="sega-sky-section">
    <a href="http://sega.c0.pl" target="_blank">
        <img src="http://www.sega.c0.pl/rpgexe_pliki/logo_segasky_pl.png" 
             alt="Logo SEGA-SKY" 
             class="sega-sky-logo">
    </a>
    <div class="sega-sky-title"><?php echo $t['sega_sky_title']; ?></div>
    <div class="sega-sky-subtitle"><?php echo $t['sega_sky_subtitle']; ?></div>
</div>
                
                <div class="contact-info">
                    <p style="margin-bottom: 1.5rem; font-size: 1rem; line-height: 1.6;">
                        <?php echo $t['contact_description']; ?>
                    </p>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="contact-text">
                            <strong><?php echo $t['contact_forum']; ?></strong> <?php echo $t['contact_forum_text']; ?><br>
                            <a href="http://sega.c0.pl/forum" target="_blank">http://sega.c0.pl/forum</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="contact-text">
                            <strong><?php echo $t['contact_about']; ?></strong> <?php echo $t['contact_about_text']; ?><br>
                            <a href="http://sega.c0.pl/redakcja_team.html" target="_blank">http://sega.c0.pl/redakcja_team.html</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <strong><?php echo $t['contact_email']; ?></strong> <a href="mailto:rolly@sega.c0.pl">rolly@sega.c0.pl</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div class="contact-text">
                            <strong><?php echo $t['contact_support']; ?></strong> <a href="https://www.paypal.com/paypalme/segasky" target="_blank">www.paypal.com/paypalme/segasky</a>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="main-footer">
            <div class="footer-content">
                <p>&copy; 1999-2025 Polski Portal SEGA-SKY. Autor - Przemysław "Rolly" Robak. | D2 Dreamcast | Kenji Eno's Legacy</p>
                <p>All trademarks (SEGA / Warp) and copyrighted materials are property of their respective owners</p>
            </div>
        </footer>

        <!-- Modal -->
        <div id="imageModal" class="modal">
            <span class="close" onclick="closeModal()">&times;</span>
            <img class="modal-content" id="modalImage" alt="Powiększone zdjęcie z archiwum">
        </div>
    </div>

    <script>
        // Modal functions
        function openModal(imageSrc) {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('imageModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
        
        function closeModal() {
            document.getElementById('imageModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Smooth scrolling for navigation
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetSection = document.querySelector(targetId);
                
                // Update active nav link
                document.querySelectorAll('.nav-link').forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
                
                if (targetSection) {
                    targetSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add scroll effect to navigation
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('.section');
            const navLinks = document.querySelectorAll('.nav-link');
            
            let currentSection = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                
                if (window.scrollY >= sectionTop - 100) {
                    currentSection = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + currentSection) {
                    link.classList.add('active');
                }
            });
        });

        // Add loading animation to images
        document.addEventListener('DOMContentLoaded', function() {
            const images = document.querySelectorAll('.gallery-image');
            images.forEach(img => {
                img.addEventListener('load', function() {
                    this.style.opacity = '1';
                });
                // Ustaw domyślną przezroczystość tylko jeśli obrazek nie jest jeszcze załadowany
                if (!img.complete) {
                    img.style.opacity = '0';
                    img.style.transition = 'opacity 0.3s ease';
                }
            });
        });

        // Add hover effects to cards
        document.querySelectorAll('.gallery-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px) scale(1.02)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Like button animation
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('like-btn')) {
                e.target.classList.add('shake');
                setTimeout(() => {
                    e.target.classList.remove('shake');
                }, 500);
            }
        });

        // Preload images for better performance
        function preloadImages() {
            const images = document.querySelectorAll('.gallery-image');
            images.forEach(img => {
                const preloadImage = new Image();
                preloadImage.src = img.src;
            });
        }

        // Call preload after page load
        window.addEventListener('load', preloadImages);
    </script>
</body>
</html>
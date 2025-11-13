<?php
error_reporting(0);
ini_set('display_errors', 0);

$password = 'admin';
session_start();
function getCommonCSS() {
    return '<style>
    :root {
        --primary-color: #667eea;
        --secondary-color: #764ba2;
        --success-color: #10b981;
        --danger-color: #ef4444;
        --warning-color: #f59e0b;
        --info-color: #3b82f6;
        --dark-color: #1f2937;
        --light-bg: #f9fafb;
        --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --card-shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    * {
        box-sizing: border-box;
    }
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        color: #1f2937;
    }
    .container {
        background: white;
        border-radius: 16px;
        box-shadow: var(--card-shadow-hover);
        padding: 30px;
        margin: 20px 0;
    }
    .login-box {
        background: white;
        padding: 40px;
        border-radius: 16px;
        max-width: 450px;
        margin: 100px auto;
        box-shadow: var(--card-shadow-hover);
    }
    .login-box h2 {
        margin-top: 0;
        color: var(--primary-color);
        text-align: center;
        font-size: 28px;
        margin-bottom: 30px;
    }
    .panel {
        background: white;
        padding: 25px;
        border-radius: 12px;
        margin-bottom: 20px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
    }
    .panel:hover {
        box-shadow: var(--card-shadow-hover);
    }
    .panel-header {
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        user-select: none;
        transition: color 0.2s;
    }
    .panel-header:hover {
        color: var(--primary-color);
    }
    .panel-header h2 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .panel-header span {
        font-size: 24px;
        font-weight: bold;
        color: var(--primary-color);
        transition: transform 0.3s;
    }
    .panel.collapsed .panel-header span {
        transform: rotate(0deg);
    }
    .panel-content {
        margin-top: 20px;
        animation: slideDown 0.3s ease;
    }
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .collapsed .panel-content {
        display: none;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden;
    }
    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
    }
    th {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        font-weight: 600;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    th.sortable {
        cursor: pointer;
        user-select: none;
        transition: background 0.2s;
    }
    th.sortable:hover {
        background: linear-gradient(135deg, #5568d3, #6a3f8f);
    }
    tbody tr {
        transition: background 0.2s;
    }
    tbody tr:nth-child(even) {
        background-color: #f9fafb;
    }
    tbody tr:hover {
        background-color: #f3f4f6;
        transform: scale(1.01);
    }
    .btn {
        padding: 8px 16px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        text-decoration: none;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }
    .btn:active {
        transform: translateY(0);
    }
    .btn-danger {
        background: linear-gradient(135deg, var(--danger-color), #dc2626);
    }
    .btn-warning {
        background: linear-gradient(135deg, var(--warning-color), #d97706);
    }
    .btn-info {
        background: linear-gradient(135deg, var(--info-color), #2563eb);
    }
    .btn-secondary {
        background: linear-gradient(135deg, #6b7280, #4b5563);
    }
    .btn-primary {
        background: linear-gradient(135deg, var(--info-color), #2563eb);
    }
    .file-upload {
        margin: 20px 0;
        padding: 20px;
        background: var(--light-bg);
        border-radius: 8px;
        border: 2px dashed #d1d5db;
        transition: all 0.3s;
    }
    .file-upload.drag-over {
        border-color: var(--primary-color);
        background: #eef2ff;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--dark-color);
    }
    .form-control {
        width: 100%;
        padding: 10px 14px;
        box-sizing: border-box;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.2s;
    }
    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    textarea {
        width: 100%;
        height: 400px;
        font-family: "Consolas", "Monaco", monospace;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px;
        resize: vertical;
    }
    .breadcrumb {
        padding: 12px 20px;
        margin-bottom: 20px;
        list-style: none;
        background: var(--light-bg);
        border-radius: 8px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .breadcrumb a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }
    .breadcrumb a:hover {
        color: var(--secondary-color);
        text-decoration: underline;
    }
    .batch-actions {
        background: var(--light-bg);
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .batch-actions strong {
        margin-right: 10px;
        color: var(--dark-color);
    }
    .checkbox-cell {
        width: 40px;
        text-align: center;
    }
    .new-actions {
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    input[type="password"] {
        width: 100%;
        padding: 12px 14px;
        margin: 8px 0;
        box-sizing: border-box;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.2s;
    }
    input[type="password"]:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    input[type="submit"] {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 12px 24px;
        border: none;
        cursor: pointer;
        width: 100%;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    input[type="submit"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }
    .search-box {
        margin-bottom: 20px;
        position: relative;
    }
    .search-box input {
        padding-left: 40px;
    }
    .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }
    .file-icon {
        margin-right: 8px;
        font-size: 18px;
    }
    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        padding: 16px 20px;
        border-radius: 8px;
        box-shadow: var(--card-shadow-hover);
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 10000;
        animation: slideInRight 0.3s ease;
        min-width: 300px;
    }
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    .toast.success {
        border-left: 4px solid var(--success-color);
    }
    .toast.error {
        border-left: 4px solid var(--danger-color);
    }
    .toast.info {
        border-left: 4px solid var(--info-color);
    }
    .toast.warning {
        border-left: 4px solid var(--warning-color);
    }
    h1 {
        color: white;
        text-align: center;
        margin: 20px 0;
        font-size: 32px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }
    .operation-icons {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        justify-content: center;
        padding: 20px 0;
    }
    .operation-icon {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 90px;
        height: 90px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: var(--card-shadow);
        text-decoration: none;
    }
    .operation-icon:hover {
        transform: translateY(-5px);
        box-shadow: var(--card-shadow-hover);
    }
    .operation-icon i {
        font-size: 28px;
        margin-bottom: 8px;
    }
    .operation-icon span {
        font-size: 12px;
        font-weight: 500;
    }
    .modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .modal-content {
        background-color: white;
        margin: 5% auto;
        padding: 30px;
        border-radius: 16px;
        width: 90%;
        max-width: 600px;
        box-shadow: var(--card-shadow-hover);
        animation: slideDown 0.3s ease;
        position: relative;
    }
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e5e7eb;
    }
    .modal-header h3 {
        margin: 0;
        color: var(--primary-color);
        font-size: 24px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .close-modal {
        color: #9ca3af;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.2s;
        background: none;
        border: none;
        padding: 0;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }
    .close-modal:hover {
        color: var(--danger-color);
        background: #fee2e2;
    }
    @media (max-width: 768px) {
        body {
            padding: 10px;
        }
        .container, .panel, .login-box {
            padding: 20px;
        }
        table {
            font-size: 12px;
        }
        th, td {
            padding: 8px;
        }
        .btn {
            padding: 6px 12px;
            font-size: 12px;
        }
        .operation-icon {
            width: 80px;
            height: 80px;
        }
        .operation-icon i {
            font-size: 24px;
        }
        .operation-icon span {
            font-size: 11px;
        }
        .modal-content {
            width: 95%;
            padding: 20px;
            margin: 10% auto;
        }
    }
    </style>';
}
// 递归提取 tar 文件的辅助函数
function extractTarFiles($phar, $targetDir, $basePath = '', &$extractedCount) {
    try {
        // 尝试直接遍历 PharData
        $iterator = $phar->getIterator();
        foreach ($iterator as $file) {
            $fileName = $file->getFileName();
            
            // 跳过 "." 和 ".."
            if ($fileName === '.' || $fileName === '..' || empty($fileName)) {
                continue;
            }
            
            // 构建完整路径
            $relativePath = $basePath ? $basePath . '/' . $fileName : $fileName;
            $relativePath = str_replace('\\', '/', $relativePath);
            $relativePath = trim($relativePath, '/');
            
            if (empty($relativePath)) {
                continue;
            }
            
            $destPath = $targetDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            
            if ($file->isFile()) {
                // 提取文件
                $destDir = dirname($destPath);
                if (!is_dir($destDir)) {
                    @mkdir($destDir, 0755, true);
                }
                
                // 使用流方式复制文件
                $sourceHandle = @fopen($file->getPathName(), 'rb');
                if ($sourceHandle) {
                    $destHandle = @fopen($destPath, 'wb');
                    if ($destHandle) {
                        while (!feof($sourceHandle)) {
                            $data = @fread($sourceHandle, 8192);
                            if ($data === false || strlen($data) === 0) break;
                            @fwrite($destHandle, $data);
                        }
                        @fclose($destHandle);
                        $extractedCount++;
                    }
                    @fclose($sourceHandle);
                }
            } elseif ($file->isDir()) {
                // 创建目录
                if (!is_dir($destPath)) {
                    @mkdir($destPath, 0755, true);
                }
                
                // 递归处理子目录
                if ($file instanceof PharData) {
                    extractTarFiles($file, $targetDir, $relativePath, $extractedCount);
                }
            }
        }
        return true;
    } catch (Exception $e) {
        // 如果递归方法失败，返回 false，让调用者尝试其他方法
        return false;
    }
}

// 添加压缩处理函数
function handleCompress() {
    if (!isset($_POST['selected_files']) || empty($_POST['selected_files'])) {
        echo showToast('请选择要压缩的文件', 'warning');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }

    $targetDir = $_SESSION['current_dir'];
    $zipName = isset($_POST['zip_name']) ? $_POST['zip_name'] : 'archive_'.date('YmdHis').'.zip';
    
    if (pathinfo($zipName, PATHINFO_EXTENSION) !== 'zip') {
        $zipName .= '.zip';
    }

    $zipPath = $targetDir . DIRECTORY_SEPARATOR . $zipName;
    
    $zip = new ZipArchive();
    if ($zip->open($zipPath, ZipArchive::CREATE) !== TRUE) {
        echo showToast('无法创建ZIP文件', 'error');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }

    $addedCount = 0;
    foreach ($_POST['selected_files'] as $file) {
        $filePath = $targetDir . DIRECTORY_SEPARATOR . $file;
        
        if (is_dir($filePath)) {
            addFolderToZip($zip, $filePath, $file);
            $addedCount++;
        } elseif (is_file($filePath)) {
            $zip->addFile($filePath, $file);
            $addedCount++;
        }
    }

    $zip->close();
    echo showToast('成功压缩 '.$addedCount.' 个文件/目录', 'success');
    echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
    exit;
}

function addFolderToZip($zip, $folder, $baseName = '') {
    $files = array_diff(scandir($folder), array('.', '..'));
    
    foreach ($files as $file) {
        $path = $folder . DIRECTORY_SEPARATOR . $file;
        $localName = $baseName ? $baseName . '/' . $file : $file;
        
        if (is_dir($path)) {
            $zip->addEmptyDir($localName);
            addFolderToZip($zip, $path, $localName);
        } else {
            $zip->addFile($path, $localName);
        }
    }
}

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    if (isset($_POST['password']) && $_POST['password'] === $password) {
        $_SESSION['logged_in'] = true;
    } else {
        showLoginForm();
        exit;
    }
}

if (!isset($_SESSION['current_dir'])) {
    $_SESSION['current_dir'] = getcwd();
}

if (!isset($_SESSION['panel_states'])) {
    $_SESSION['panel_states'] = [
        'file_operations' => false,
        'file_management' => true
    ];
}

if (isset($_GET['toggle_panel'])) {
    $panel = $_GET['toggle_panel'];
    if (isset($_SESSION['panel_states'][$panel])) {
        $_SESSION['panel_states'][$panel] = !$_SESSION['panel_states'][$panel];
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'upload': handleUpload(); break;
        case 'compress': handleCompress(); break;
        case 'unzip': handleUnzip(); break;
        case 'delete': handleDelete(); break;
        case 'batch_delete': handleBatchDelete(); break;
        case 'batch_move': handleBatchMove(); break;
        case 'download': handleRemoteDownload(); break;
        case 'rename': handleRename(); break;
        case 'edit': handleEdit(); break;
        case 'save': handleSave(); break;
        case 'move': handleMove(); break;
        case 'changedir': handleChangeDir(); break;
        case 'newfile': handleNewFile(); break;
        case 'newfolder': handleNewFolder(); break;
        case 'logout':
            session_destroy();
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
    }
}

showMainInterface();

function showLoginForm() {
    echo '<!DOCTYPE html><html><head>
    <title>PHP主机面板 - 登录</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    '.getCommonCSS().'
    </head><body>
    <div class="login-box">
        <h2><i class="fas fa-lock"></i> PHP主机面板登录</h2>
        <form method="post">
            <div class="form-group">
                <label for="password"><i class="fas fa-key"></i> 密码:</label>
                <input type="password" id="password" name="password" required placeholder="请输入密码">
            </div>
            <input type="submit" value="登录">
        </form>
    </div>
    </body></html>';
}

function showMainInterface() {
    $currentDir = $_SESSION['current_dir'];
    $files = scandir($currentDir);
    
    echo '<!DOCTYPE html><html><head>
    <title>PHP主机面板</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    '.getCommonCSS().'
    </head><body>
    <div class="container">
    <h1><i class="fas fa-server"></i> PHP主机面板</h1>
    <div class="breadcrumb">';
    
    // 处理Windows路径（如 C:\Users\...）
    $normalizedPath = str_replace('\\', '/', $currentDir);
    
    // 检查是否是Windows绝对路径（如 C:/Users/...）
    if (preg_match('/^([A-Za-z]:)(\/.*)$/', $normalizedPath, $matches)) {
        // Windows路径：显示盘符和所有目录
        $drive = $matches[1];
        $pathAfterDrive = $matches[2];
        $pathParts = array_filter(explode('/', $pathAfterDrive));
        $pathParts = array_values($pathParts);
        
        // 显示盘符（不可点击，因为无法导航到盘符）
        echo '<span style="color: #6b7280;"><i class="fas fa-hdd"></i> '.htmlspecialchars($drive).'</span> <i class="fas fa-chevron-right" style="color: #9ca3af; font-size: 12px;"></i> ';
        
        // 显示所有目录部分
        $currentPath = $drive;
        foreach ($pathParts as $index => $part) {
            if (!empty($part)) {
                $currentPath .= '/' . $part;
                $isEditable = isDirEditable($currentPath, $currentDir);
                
                if ($isEditable) {
                    // 可编辑的目录显示为可点击链接
                    echo '<a href="?action=changedir&dir='.urlencode($currentPath).'"><i class="fas fa-folder"></i> '.htmlspecialchars($part).'</a>';
                } else {
                    // 不可编辑的目录显示为灰色文本
                    echo '<span style="color: #6b7280;"><i class="fas fa-folder"></i> '.htmlspecialchars($part).'</span>';
                }
                
                // 如果不是最后一个，添加分隔符
                if ($index < count($pathParts) - 1) {
                    echo ' <i class="fas fa-chevron-right" style="color: #9ca3af; font-size: 12px;"></i> ';
                }
            }
        }
    } else {
        // Unix/Linux路径：显示从根目录开始的所有目录
        $pathParts = array_filter(explode('/', $normalizedPath));
        $pathParts = array_values($pathParts);
        $totalParts = count($pathParts);
        
        // 显示根目录符号（如果路径以/开头）
        if (strpos($normalizedPath, '/') === 0) {
            echo '<span style="color: #6b7280;"><i class="fas fa-home"></i> /</span>';
            if ($totalParts > 0) {
                echo ' <i class="fas fa-chevron-right" style="color: #9ca3af; font-size: 12px;"></i> ';
            }
        }
        
        // 显示所有目录部分
        $currentPath = '';
        foreach ($pathParts as $index => $part) {
            if (!empty($part)) {
                // 构建完整路径
                if (strpos($normalizedPath, '/') === 0) {
                    $currentPath = '/' . implode('/', array_slice($pathParts, 0, $index + 1));
                } else {
                    $currentPath .= '/' . $part;
                }
                
                $isEditable = isDirEditable($currentPath, $currentDir);
                
                if ($isEditable) {
                    // 可编辑的目录显示为可点击链接
                    echo '<a href="?action=changedir&dir='.urlencode($currentPath).'"><i class="fas fa-folder"></i> '.htmlspecialchars($part).'</a>';
                } else {
                    // 不可编辑的目录显示为灰色文本
                    echo '<span style="color: #6b7280;"><i class="fas fa-folder"></i> '.htmlspecialchars($part).'</span>';
                }
                
                // 如果不是最后一个，添加分隔符
                if ($index < $totalParts - 1) {
                    echo ' <i class="fas fa-chevron-right" style="color: #9ca3af; font-size: 12px;"></i> ';
                }
            }
        }
    }
    
    echo '</div>
    <div class="panel">
    <div class="panel-header">
    <h2><i class="fas fa-tools"></i> 文件操作</h2></div>
    <div class="panel-content">
    <div class="operation-icons">
        <div class="operation-icon" onclick="openModal(\'uploadModal\')">
            <i class="fas fa-upload"></i>
            <span>上传文件</span>
        </div>
        <div class="operation-icon" onclick="openModal(\'unzipModal\')">
            <i class="fas fa-file-archive"></i>
            <span>解压文件</span>
        </div>
        <div class="operation-icon" onclick="openModal(\'downloadModal\')">
            <i class="fas fa-download"></i>
            <span>远程下载</span>
        </div>
        <div class="operation-icon" onclick="openModal(\'newFileModal\')">
            <i class="fas fa-file-circle-plus"></i>
            <span>新建文件</span>
        </div>
        <div class="operation-icon" onclick="openModal(\'newFolderModal\')">
            <i class="fas fa-folder-plus"></i>
            <span>新建文件夹</span>
        </div>
        <div class="operation-icon" onclick="openModal(\'systemInfoModal\')">
            <i class="fas fa-server"></i>
            <span>系统信息</span>
        </div>
    </div>
    
    <!-- 上传文件模态框 -->
    <div id="uploadModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-upload"></i> 上传文件</h3>
                <button class="close-modal" onclick="closeModal(\'uploadModal\')">&times;</button>
            </div>
            <form class="file-upload" id="uploadForm" action="?action=upload" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label><i class="fas fa-file"></i> 选择文件:</label>
                    <input type="file" name="file" id="fileInput" required>
                    <p style="margin-top: 10px; color: #6b7280; font-size: 14px;">拖拽文件到此处或点击选择文件</p>
                </div>
                <button type="submit" class="btn"><i class="fas fa-upload"></i> 上传文件</button>
            </form>
        </div>
    </div>
    
    <!-- 解压文件模态框 -->
    <div id="unzipModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-file-archive"></i> 解压文件</h3>
                <button class="close-modal" onclick="closeModal(\'unzipModal\')">&times;</button>
            </div>
            <form action="?action=unzip" method="post">
                <div class="form-group">
                    <label for="zipfile"><i class="fas fa-file-archive"></i> 选择压缩文件 (ZIP/TAR.GZ):</label>
                    <select name="zipfile" id="zipfile" class="form-control" required>';
    
    $hasArchive = false;
    foreach ($files as $file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $filename = strtolower($file);
        // 支持 .zip 和 .tar.gz / .tgz
        if ($ext === 'zip' || $ext === 'gz' || substr($filename, -7) === '.tar.gz' || substr($filename, -4) === '.tgz') {
            echo '<option value="'.htmlspecialchars($file).'">'.htmlspecialchars($file).'</option>';
            $hasArchive = true;
        }
    }
    if (!$hasArchive) {
        echo '<option value="">当前目录没有压缩文件</option>';
    }
    
    echo '</select>
                </div>
                <button type="submit" class="btn"'.($hasArchive ? '' : ' disabled').'><i class="fas fa-file-archive"></i> 解压文件</button>
            </form>
        </div>
    </div>
    
    <!-- 远程下载模态框 -->
    <div id="downloadModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-download"></i> 远程下载</h3>
                <button class="close-modal" onclick="closeModal(\'downloadModal\')">&times;</button>
            </div>
            <form action="?action=download" method="post">
                <div class="form-group">
                    <label for="remote_url"><i class="fas fa-link"></i> 下载地址:</label>
                    <input type="url" id="remote_url" name="remote_url" class="form-control" placeholder="https://example.com/file.zip" required>
                </div>
                <div class="form-group">
                    <label for="save_as"><i class="fas fa-save"></i> 保存为:</label>
                    <input type="text" id="save_as" name="save_as" class="form-control" placeholder="filename.ext">
                </div>
                <button type="submit" class="btn"><i class="fas fa-download"></i> 下载文件</button>
            </form>
        </div>
    </div>
    
    <!-- 新建文件模态框 -->
    <div id="newFileModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-file-circle-plus"></i> 新建文件</h3>
                <button class="close-modal" onclick="closeModal(\'newFileModal\')">&times;</button>
            </div>
            <form method="post" action="?action=newfile">
                <div class="form-group">
                    <label for="filename"><i class="fas fa-file"></i> 文件名:</label>
                    <input type="text" id="filename" name="filename" class="form-control" placeholder="example.txt" required>
                </div>
                <button type="submit" class="btn"><i class="fas fa-check"></i> 创建文件</button>
            </form>
        </div>
    </div>
    
    <!-- 新建文件夹模态框 -->
    <div id="newFolderModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-folder-plus"></i> 新建文件夹</h3>
                <button class="close-modal" onclick="closeModal(\'newFolderModal\')">&times;</button>
            </div>
            <form method="post" action="?action=newfolder">
                <div class="form-group">
                    <label for="foldername"><i class="fas fa-folder"></i> 文件夹名:</label>
                    <input type="text" id="foldername" name="foldername" class="form-control" placeholder="新文件夹名称" required>
                </div>
                <button type="submit" class="btn"><i class="fas fa-check"></i> 创建文件夹</button>
            </form>
        </div>
    </div>
    
    <!-- 系统信息模态框 -->
    <div id="systemInfoModal" class="modal">
        <div class="modal-content" style="max-width: 900px; max-height: 90vh; overflow-y: auto;">
            <div class="modal-header">
                <h3><i class="fas fa-server"></i> 系统信息</h3>
                <button class="close-modal" onclick="closeModal(\'systemInfoModal\')">&times;</button>
            </div>
            <div style="padding: 20px 0;">
                '.getSystemInfo().'
            </div>
        </div>
    </div>
    </div></div>
    
    <div class="panel '.($_SESSION['panel_states']['file_management']?'':'collapsed').'">
    <div class="panel-header" onclick="window.location.href=\'?toggle_panel=file_management\'">
    <h2><i class="fas fa-folder-open"></i> 文件管理</h2><span>'.($_SESSION['panel_states']['file_management']?'<i class="fas fa-minus"></i>':'<i class="fas fa-plus"></i>').'</span></div>
    <div class="panel-content">
    
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" class="form-control" placeholder="搜索文件或文件夹...">
    </div>
    
    <form id="batchForm" method="post">
    <div class="batch-actions">
        <strong><i class="fas fa-tasks"></i> 批量操作:</strong>
        <button type="submit" formaction="?action=batch_delete" class="btn btn-danger" onclick="return confirm(\'确定删除选中的文件/目录?\')"><i class="fas fa-trash"></i> 删除选中</button>
        <button type="submit" formaction="?action=batch_move" class="btn btn-secondary"><i class="fas fa-arrows-alt"></i> 移动选中</button>
        <button type="submit" formaction="?action=compress" class="btn btn-info"><i class="fas fa-compress"></i> 压缩选中</button>
    </div>
    <table id="fileTable">
    <thead>
    <tr>
        <th class="checkbox-cell"><input type="checkbox" onclick="toggleCheckboxes(this)"></th>
        <th class="sortable" onclick="sortTable(1)">文件名 <i class="fas fa-sort"></i></th>
        <th class="sortable" onclick="sortTable(2)">大小 <i class="fas fa-sort"></i></th>
        <th class="sortable" onclick="sortTable(3)">修改日期 <i class="fas fa-sort"></i></th>
        <th>操作</th>
    </tr>
    </thead>
    <tbody>';
    
    foreach ($files as $file) {
        if ($file === '.' || $file === '..' || $file === basename(__FILE__)) continue;
        
        $filePath = $currentDir . DIRECTORY_SEPARATOR . $file;
        $fileSize = is_dir($filePath) ? '-' : formatSizeUnits(filesize($filePath));
        $modified = date('Y-m-d H:i:s', filemtime($filePath));
        $isDir = is_dir($filePath);
        
        echo '<tr data-filename="'.htmlspecialchars(strtolower($file)).'">
        <td class="checkbox-cell"><input type="checkbox" name="selected_files[]" value="'.htmlspecialchars($file).'"></td>
        <td>';
        
        if ($isDir) {
            echo getFileIcon($file, true).'<a href="?action=changedir&dir='.urlencode($filePath).'">'.htmlspecialchars($file).'/</a>';
        } else {
            echo getFileIcon($file, false).htmlspecialchars($file);
        }
        
        echo '</td><td>'.$fileSize.'</td><td>'.$modified.'</td><td>';
        
        if (!$isDir) {
            echo '<a href="'.htmlspecialchars($file).'" class="btn" download><i class="fas fa-download"></i> 下载</a> ';
            echo '<a href="?action=edit&file='.urlencode($file).'" class="btn btn-info"><i class="fas fa-edit"></i> 编辑</a> ';
            echo '<a href="?action=rename&file='.urlencode($file).'" class="btn btn-secondary"><i class="fas fa-i-cursor"></i> 重命名</a> ';
            echo '<a href="?action=move&file='.urlencode($file).'" class="btn btn-secondary"><i class="fas fa-arrows-alt"></i> 移动</a> ';
            echo '<a href="?action=delete&file='.urlencode($file).'" class="btn btn-danger" onclick="return confirm(\'确定删除?\')"><i class="fas fa-trash"></i> 删除</a>';
        } else {
            echo '<a href="?action=rename&file='.urlencode($file).'" class="btn btn-secondary"><i class="fas fa-i-cursor"></i> 重命名</a> ';
            echo '<a href="?action=move&file='.urlencode($file).'" class="btn btn-secondary"><i class="fas fa-arrows-alt"></i> 移动</a> ';
            echo '<a href="?action=delete&file='.urlencode($file).'" class="btn btn-danger" onclick="return confirm(\'确定删除此目录及其所有内容?\')"><i class="fas fa-trash"></i> 删除</a>';
        }
        
        echo '</td></tr>';
    }
    
    echo '</tbody></table></form></div></div>
    <div style="text-align: right; margin-top: 20px;">
    <a href="?action=logout" class="btn btn-warning"><i class="fas fa-sign-out-alt"></i> 退出登录</a>
    </div>
    </div>
    <script>
    let sortDirection = {};
    function toggleCheckboxes(source) {
        var checkboxes = document.querySelectorAll(\'input[type="checkbox"][name="selected_files[]"]\');
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = source.checked;
        }
    }
    function sortTable(column) {
        const table = document.getElementById("fileTable");
        const tbody = table.querySelector("tbody");
        const rows = Array.from(tbody.querySelectorAll("tr"));
        const isAsc = !sortDirection[column] || sortDirection[column] === "desc";
        sortDirection[column] = isAsc ? "asc" : "desc";
        rows.sort((a, b) => {
            let aVal = a.cells[column].textContent.trim();
            let bVal = b.cells[column].textContent.trim();
            if (column === 2) {
                aVal = parseFloat(aVal) || (aVal === "-" ? -1 : 0);
                bVal = parseFloat(bVal) || (bVal === "-" ? -1 : 0);
            } else if (column === 3) {
                aVal = new Date(aVal);
                bVal = new Date(bVal);
            }
            if (aVal < bVal) return isAsc ? -1 : 1;
            if (aVal > bVal) return isAsc ? 1 : -1;
            return 0;
        });
        rows.forEach(row => tbody.appendChild(row));
    }
    document.getElementById("searchInput").addEventListener("input", function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll("#fileTable tbody tr");
        rows.forEach(row => {
            const filename = row.getAttribute("data-filename");
            if (filename.includes(searchTerm)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
    function openModal(modalId) {
        document.getElementById(modalId).style.display = "block";
        document.body.style.overflow = "hidden";
    }
    function closeModal(modalId) {
        document.getElementById(modalId).style.display = "none";
        document.body.style.overflow = "auto";
    }
    window.onclick = function(event) {
        if (event.target.classList.contains("modal")) {
            event.target.style.display = "none";
            document.body.style.overflow = "auto";
        }
    }
    const uploadForm = document.getElementById("uploadForm");
    const fileInput = document.getElementById("fileInput");
    if (uploadForm && fileInput) {
        uploadForm.addEventListener("dragover", function(e) {
            e.preventDefault();
            uploadForm.classList.add("drag-over");
        });
        uploadForm.addEventListener("dragleave", function() {
            uploadForm.classList.remove("drag-over");
        });
        uploadForm.addEventListener("drop", function(e) {
            e.preventDefault();
            uploadForm.classList.remove("drag-over");
            if (e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
            }
        });
    }
    </script>
    </body></html>';
}

function handleUpload() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    
    if (isset($_FILES['file'])) {
        $targetDir = $_SESSION['current_dir'];
        $targetFile = $targetDir . DIRECTORY_SEPARATOR . basename($_FILES['file']['name']);
        
        if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
            echo showToast('文件上传成功', 'success');
            echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        } else {
            echo showToast('文件上传失败', 'error');
            echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        }
    }
    exit;
}

function handleUnzip() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    
    if (isset($_POST['zipfile'])) {
        $targetDir = $_SESSION['current_dir'];
        $archiveFile = $targetDir . DIRECTORY_SEPARATOR . $_POST['zipfile'];
        
        if (!file_exists($archiveFile)) {
            echo showToast('文件不存在', 'error');
            echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
            exit;
        }
        
        $filename = strtolower($_POST['zipfile']);
        $ext = strtolower(pathinfo($archiveFile, PATHINFO_EXTENSION));
        
        // 检测文件类型
        $isZip = ($ext === 'zip');
        $isTarGz = ($ext === 'gz' && (substr($filename, -7) === '.tar.gz' || substr($filename, -4) === '.tgz'));
        
        if ($isZip) {
            // 解压 ZIP 文件
            $zip = new ZipArchive;
            if ($zip->open($archiveFile) === TRUE) {
                $zip->extractTo($targetDir);
                $zip->close();
                echo showToast('解压成功', 'success');
                echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
            } else {
                echo showToast('解压失败', 'error');
                echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
            }
        } elseif ($isTarGz) {
            // 解压 TAR.GZ 文件
            $success = false;
            $errorMsg = '';
            $tempTarFile = '';
            
            // 方法1: 尝试使用 shell 命令 (最可靠的方法)
            if (function_exists('shell_exec')) {
                $disabled = explode(',', ini_get('disable_functions'));
                if (!in_array('shell_exec', $disabled)) {
                    $command = 'tar -xzf ' . escapeshellarg($archiveFile) . ' -C ' . escapeshellarg($targetDir) . ' 2>&1';
                    $output = @shell_exec($command);
                    // tar 命令成功时通常不输出内容
                    if ($output === null || trim($output) === '') {
                        $success = true;
                    } else {
                        $errorMsg = 'tar命令错误: ' . trim($output);
                    }
                }
            }
            
            // 方法2: 如果 shell 命令失败，尝试手动解压（先解压gz，再解压tar）- 更可靠
            if (!$success && function_exists('gzopen') && class_exists('PharData')) {
                try {
                    // 先解压 .gz 文件得到 .tar 文件
                    $tempTarFile = $targetDir . DIRECTORY_SEPARATOR . 'temp_' . uniqid() . '.tar';
                    $gz = @gzopen($archiveFile, 'rb');
                    if ($gz) {
                        $tar = @fopen($tempTarFile, 'wb');
                        if ($tar) {
                            $bufferSize = 8192;
                            while (!gzeof($gz)) {
                                $data = @gzread($gz, $bufferSize);
                                if ($data === false) break;
                                @fwrite($tar, $data);
                            }
                            @fclose($tar);
                            @gzclose($gz);
                            
                            // 检查临时文件是否创建成功
                            if (file_exists($tempTarFile) && filesize($tempTarFile) > 0) {
                                // 再解压 .tar 文件 - 完全手动提取，避免 extractTo 的 "." 目录问题
                                try {
                                    $phar = new PharData($tempTarFile);
                                    $extractedCount = 0;
                                    
                                    // 使用多种方法尝试提取文件
                                    // 方法A: 使用递归函数（最基础的方法）
                                    $extractedCount = 0;
                                    if (extractTarFiles($phar, $targetDir, '', $extractedCount)) {
                                        if ($extractedCount > 0) {
                                            $success = true;
                                        }
                                    }
                                    
                                    // 方法B: 如果递归函数失败，尝试使用迭代器
                                    if (!$success) {
                                        try {
                                            $iterator = new RecursiveIteratorIterator(
                                                $phar, 
                                                RecursiveIteratorIterator::LEAVES_ONLY
                                            );
                                            
                                            foreach ($iterator as $file) {
                                                if ($file->isFile()) {
                                                    // 尝试多种方法获取相对路径
                                                    $relativePath = '';
                                                    
                                                    // 方法1: 使用 getSubPathname()
                                                    if (method_exists($file, 'getSubPathname')) {
                                                        $relativePath = $file->getSubPathname();
                                                    }
                                                    
                                                    // 方法2: 如果 getSubPathname() 不可用，手动计算
                                                    if (empty($relativePath) && method_exists($file, 'getSubPath')) {
                                                        $subPath = $file->getSubPath();
                                                        $fileName = $file->getFileName();
                                                        $relativePath = $subPath ? $subPath . '/' . $fileName : $fileName;
                                                    }
                                                    
                                                    // 方法3: 从完整路径中提取
                                                    if (empty($relativePath)) {
                                                        $fullPath = $file->getPathName();
                                                        $pharPath = $phar->getPath();
                                                        if (strpos($fullPath, $pharPath) === 0) {
                                                            $relativePath = substr($fullPath, strlen($pharPath) + 1);
                                                        }
                                                    }
                                                    
                                                    // 跳过 "."、".." 和空路径
                                                    if (empty($relativePath) || 
                                                        $relativePath === '.' || 
                                                        trim($relativePath, '/\\') === '' ||
                                                        basename($relativePath) === '.' || 
                                                        basename($relativePath) === '..') {
                                                        continue;
                                                    }
                                                    
                                                    $destPath = $targetDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
                                                    $destDir = dirname($destPath);
                                                    if (!is_dir($destDir)) {
                                                        @mkdir($destDir, 0755, true);
                                                    }
                                                    
                                                    $sourceHandle = @fopen($file->getPathName(), 'rb');
                                                    if ($sourceHandle) {
                                                        $destHandle = @fopen($destPath, 'wb');
                                                        if ($destHandle) {
                                                            while (!feof($sourceHandle)) {
                                                                $data = @fread($sourceHandle, 8192);
                                                                if ($data === false || strlen($data) === 0) break;
                                                                @fwrite($destHandle, $data);
                                                            }
                                                            @fclose($destHandle);
                                                            $extractedCount++;
                                                        }
                                                        @fclose($sourceHandle);
                                                    }
                                                }
                                            }
                                            
                                            // 处理目录
                                            $dirIterator = new RecursiveIteratorIterator(
                                                $phar, 
                                                RecursiveIteratorIterator::SELF_FIRST
                                            );
                                            
                                            foreach ($dirIterator as $file) {
                                                if ($file->isDir()) {
                                                    $relativePath = '';
                                                    if (method_exists($file, 'getSubPathname')) {
                                                        $relativePath = $file->getSubPathname();
                                                    } elseif (method_exists($file, 'getSubPath')) {
                                                        $relativePath = $file->getSubPath();
                                                    }
                                                    
                                                    if (!empty($relativePath) && 
                                                        $relativePath !== '.' && 
                                                        basename($relativePath) !== '.' && 
                                                        basename($relativePath) !== '..') {
                                                        $destPath = $targetDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
                                                        if (!is_dir($destPath)) {
                                                            @mkdir($destPath, 0755, true);
                                                        }
                                                    }
                                                }
                                            }
                                            
                                            if ($extractedCount > 0) {
                                                $success = true;
                                            }
                                        } catch (Exception $e2) {
                                            // 迭代器方法失败，继续使用错误信息
                                        }
                                    }
                                    
                                    if (!$success && empty($errorMsg)) {
                                        $errorMsg = '未找到可提取的文件（tar文件可能为空或格式不正确）';
                                    }
                                } catch (Exception $e) {
                                    if (empty($errorMsg)) {
                                        $errorMsg = '解压tar失败: ' . $e->getMessage();
                                    }
                                }
                            } else {
                                if (empty($errorMsg)) {
                                    $errorMsg = '解压gz文件失败或文件为空';
                                }
                            }
                        } else {
                            @gzclose($gz);
                            if (empty($errorMsg)) {
                                $errorMsg = '无法创建临时tar文件';
                            }
                        }
                    } else {
                        if (empty($errorMsg)) {
                            $errorMsg = '无法打开gz文件';
                        }
                    }
                } catch (Exception $e) {
                    if (empty($errorMsg)) {
                        $errorMsg = '手动解压失败: ' . $e->getMessage();
                    }
                } finally {
                    // 清理临时文件
                    if (!empty($tempTarFile) && file_exists($tempTarFile)) {
                        @unlink($tempTarFile);
                    }
                }
            }
            
            // 方法3: 如果前两种方法都失败，尝试直接使用 PharData 处理 tar.gz（最后尝试）
            if (!$success && class_exists('PharData') && empty($tempTarFile)) {
                try {
                    // 直接使用 PharData 处理 tar.gz，使用递归函数
                    $phar = new PharData($archiveFile);
                    $extractedCount = 0;
                    
                    // 使用多种方法尝试提取文件
                    // 方法A: 使用递归函数（最基础的方法）
                    if (extractTarFiles($phar, $targetDir, '', $extractedCount)) {
                        if ($extractedCount > 0) {
                            $success = true;
                        }
                    }
                    
                    // 方法B: 如果递归函数失败，尝试使用迭代器
                    if (!$success) {
                        try {
                            $iterator = new RecursiveIteratorIterator(
                                $phar, 
                                RecursiveIteratorIterator::LEAVES_ONLY
                            );
                            
                            foreach ($iterator as $file) {
                                if ($file->isFile()) {
                                    // 尝试多种方法获取相对路径
                                    $relativePath = '';
                                    
                                    // 方法1: 使用 getSubPathname()
                                    if (method_exists($file, 'getSubPathname')) {
                                        $relativePath = $file->getSubPathname();
                                    }
                                    
                                    // 方法2: 如果 getSubPathname() 不可用，手动计算
                                    if (empty($relativePath) && method_exists($file, 'getSubPath')) {
                                        $subPath = $file->getSubPath();
                                        $fileName = $file->getFileName();
                                        $relativePath = $subPath ? $subPath . '/' . $fileName : $fileName;
                                    }
                                    
                                    // 方法3: 从完整路径中提取
                                    if (empty($relativePath)) {
                                        $fullPath = $file->getPathName();
                                        $pharPath = $phar->getPath();
                                        if (strpos($fullPath, $pharPath) === 0) {
                                            $relativePath = substr($fullPath, strlen($pharPath) + 1);
                                        }
                                    }
                                    
                                    // 跳过 "."、".." 和空路径
                                    if (empty($relativePath) || 
                                        $relativePath === '.' || 
                                        trim($relativePath, '/\\') === '' ||
                                        basename($relativePath) === '.' || 
                                        basename($relativePath) === '..') {
                                        continue;
                                    }
                                    
                                    $destPath = $targetDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
                                    $destDir = dirname($destPath);
                                    if (!is_dir($destDir)) {
                                        @mkdir($destDir, 0755, true);
                                    }
                                    
                                    $sourceHandle = @fopen($file->getPathName(), 'rb');
                                    if ($sourceHandle) {
                                        $destHandle = @fopen($destPath, 'wb');
                                        if ($destHandle) {
                                            while (!feof($sourceHandle)) {
                                                $data = @fread($sourceHandle, 8192);
                                                if ($data === false || strlen($data) === 0) break;
                                                @fwrite($destHandle, $data);
                                            }
                                            @fclose($destHandle);
                                            $extractedCount++;
                                        }
                                        @fclose($sourceHandle);
                                    }
                                }
                            }
                            
                            // 处理目录
                            $dirIterator = new RecursiveIteratorIterator(
                                $phar, 
                                RecursiveIteratorIterator::SELF_FIRST
                            );
                            
                            foreach ($dirIterator as $file) {
                                if ($file->isDir()) {
                                    $relativePath = '';
                                    if (method_exists($file, 'getSubPathname')) {
                                        $relativePath = $file->getSubPathname();
                                    } elseif (method_exists($file, 'getSubPath')) {
                                        $relativePath = $file->getSubPath();
                                    }
                                    
                                    if (!empty($relativePath) && 
                                        $relativePath !== '.' && 
                                        basename($relativePath) !== '.' && 
                                        basename($relativePath) !== '..') {
                                        $destPath = $targetDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
                                        if (!is_dir($destPath)) {
                                            @mkdir($destPath, 0755, true);
                                        }
                                    }
                                }
                            }
                            
                            if ($extractedCount > 0) {
                                $success = true;
                            }
                        } catch (Exception $e2) {
                            // 迭代器方法失败，继续使用错误信息
                        }
                    }
                    
                    if (!$success && empty($errorMsg)) {
                        $errorMsg = '未找到可提取的文件（tar.gz文件可能为空或格式不正确）';
                    }
                } catch (Exception $e) {
                    if (empty($errorMsg)) {
                        $errorMsg = 'PharData直接解压失败: ' . $e->getMessage();
                    }
                }
            }
            
            if ($success) {
                echo showToast('解压成功', 'success');
                echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
            } else {
                $finalMsg = !empty($errorMsg) ? $errorMsg : '系统不支持解压 TAR.GZ 文件（需要 tar 命令或 PharData 扩展）';
                echo showToast('解压失败: ' . $finalMsg, 'error');
                echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
            }
        } else {
            echo showToast('不支持的文件格式，仅支持 ZIP 和 TAR.GZ 文件', 'warning');
            echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        }
    }
    exit;
}

function handleDelete() {
    if (!isset($_GET['file'])) {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    
    $targetDir = $_SESSION['current_dir'];
    $file = $targetDir . DIRECTORY_SEPARATOR . $_GET['file'];
    
    if (is_dir($file)) {
        deleteDirectory($file);
    } else {
        unlink($file);
    }
    
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

function handleBatchDelete() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['selected_files'])) {
        echo showToast('请选择要删除的文件', 'warning');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    $targetDir = $_SESSION['current_dir'];
    $deletedCount = 0;
    
    foreach ($_POST['selected_files'] as $file) {
        $filePath = $targetDir . DIRECTORY_SEPARATOR . $file;
        
        if (is_dir($filePath)) {
            deleteDirectory($filePath);
        } else {
            unlink($filePath);
        }
        $deletedCount++;
    }
    
    echo showToast('成功删除 '.$deletedCount.' 个文件/目录', 'success');
    echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
    exit;
}

function handleBatchMove() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['selected_files'])) {
        echo showToast('请选择要移动的文件', 'warning');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    if (!isset($_POST['destination']) || empty($_POST['destination'])) {
        echo '<!DOCTYPE html><html><head>
        <title>批量移动文件</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        '.getCommonCSS().'
        </head><body>
        <div class="container">
        <div class="panel">
            <h2><i class="fas fa-arrows-alt"></i> 批量移动文件</h2>
            <p>已选择 <strong>'.count($_POST['selected_files']).'</strong> 个文件/目录</p>
            <form method="post">
                <div class="form-group">
                    <label for="destination"><i class="fas fa-folder-open"></i> 目标路径:</label>
                    <input type="text" id="destination" name="destination" class="form-control" 
                    placeholder="'.htmlspecialchars(dirname($_SESSION['current_dir']).DIRECTORY_SEPARATOR.'new_location/').'" required>
                </div>';
        
        foreach ($_POST['selected_files'] as $file) {
            echo '<input type="hidden" name="selected_files[]" value="'.htmlspecialchars($file).'">';
        }
        
        echo '<button type="submit" class="btn"><i class="fas fa-check"></i> 确认移动</button>
            <a href="'.$_SERVER['PHP_SELF'].'" class="btn btn-warning"><i class="fas fa-times"></i> 取消</a>
            </form>
        </div>
        </div>
        </body></html>';
        exit;
    }
    
    $targetDir = $_SESSION['current_dir'];
    $destination = $_POST['destination'];
    
    if (strpos($destination, '/') !== 0 && strpos($destination, ':') !== 1) {
        $destination = $targetDir . DIRECTORY_SEPARATOR . $destination;
    }
    
    $destDir = rtrim($destination, '/\\');
    if (!is_dir($destDir)) {
        if (!mkdir($destDir, 0755, true)) {
            echo showToast('无法创建目标目录', 'error');
            echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
            exit;
        }
    }
    
    $movedCount = 0;
    $errors = [];
    
    foreach ($_POST['selected_files'] as $file) {
        $sourceFile = $targetDir . DIRECTORY_SEPARATOR . $file;
        $destFile = $destDir . DIRECTORY_SEPARATOR . basename($file);
        
        if (!rename($sourceFile, $destFile)) {
            $errors[] = $file;
        } else {
            $movedCount++;
        }
    }
    
    if (empty($errors)) {
        echo showToast('成功移动 '.$movedCount.' 个文件/目录', 'success');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
    } else {
        echo showToast('移动了 '.$movedCount.' 个文件/目录，但有 '.count($errors).' 个失败', 'warning');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
    }
    exit;
}

function handleRemoteDownload() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    
    if (!isset($_POST['remote_url'])) {
        echo showToast('请输入URL', 'warning');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    $url = $_POST['remote_url'];
    $targetDir = $_SESSION['current_dir'];
    $filename = isset($_POST['save_as']) && !empty($_POST['save_as']) ? $_POST['save_as'] : basename($url);
    $savePath = $targetDir . DIRECTORY_SEPARATOR . $filename;
    
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        echo showToast('无效的URL', 'error');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    $fileContent = @file_get_contents($url);
    if ($fileContent === false) {
        echo showToast('下载失败', 'error');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    if (file_put_contents($savePath, $fileContent) === false) {
        echo showToast('保存文件失败', 'error');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    echo showToast('下载成功', 'success');
    echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
    exit;
}

function handleRename() {
    if (!isset($_GET['file'])) {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    
    $targetDir = $_SESSION['current_dir'];
    $oldFile = $targetDir . DIRECTORY_SEPARATOR . $_GET['file'];
    
    if (isset($_POST['new_name'])) {
        $newFile = $targetDir . DIRECTORY_SEPARATOR . $_POST['new_name'];
        
        if (file_exists($newFile)) {
            echo showToast('目标文件已存在', 'warning');
            echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    if (rename($oldFile, $newFile)) {
        echo showToast('重命名成功', 'success');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
    } else {
        echo showToast('重命名失败', 'error');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        }
        exit;
    }
    
    echo '<!DOCTYPE html><html><head>
    <title>重命名文件</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    '.getCommonCSS().'
    </head><body>
    <div class="container">
    <div class="panel">
        <h2><i class="fas fa-i-cursor"></i> 重命名文件</h2>
        <p>原文件名: <strong>'.htmlspecialchars($_GET['file']).'</strong></p>
        <form method="post">
            <div class="form-group">
                <label for="new_name"><i class="fas fa-file-signature"></i> 新文件名:</label>
                <input type="text" id="new_name" name="new_name" class="form-control" value="'.htmlspecialchars($_GET['file']).'" required>
            </div>
            <button type="submit" class="btn"><i class="fas fa-check"></i> 确认重命名</button>
            <a href="'.$_SERVER['PHP_SELF'].'" class="btn btn-warning"><i class="fas fa-times"></i> 取消</a>
        </form>
    </div>
    </div>
    </body></html>';
    exit;
}

function handleEdit() {
    if (!isset($_GET['file'])) {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    
    $targetDir = $_SESSION['current_dir'];
    $file = $targetDir . DIRECTORY_SEPARATOR . $_GET['file'];
    
    if (!is_file($file)) {
        echo showToast('不是有效的文件', 'error');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    $content = file_get_contents($file);
    if ($content === false) {
        echo showToast('无法读取文件', 'error');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $modeMap = [
        'php' => 'php', 'js' => 'javascript', 'css' => 'css', 'html' => 'html',
        'json' => 'json', 'xml' => 'xml', 'sql' => 'sql', 'py' => 'python',
        'java' => 'java', 'cpp' => 'cpp', 'c' => 'c', 'sh' => 'shell'
    ];
    $mode = isset($modeMap[$ext]) ? $modeMap[$ext] : 'text';
    
    echo '<!DOCTYPE html><html><head>
    <title>编辑文件</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/theme/monokai.min.css">
    '.getCommonCSS().'
    </head><body>
    <div class="container">
    <div class="panel">
        <h2><i class="fas fa-edit"></i> 编辑文件: '.htmlspecialchars($_GET['file']).'</h2>
        <form method="post" action="?action=save&file='.urlencode($_GET['file']).'">
            <div class="form-group">
                <textarea id="editor" name="content">'.htmlspecialchars($content).'</textarea>
            </div>
            <button type="submit" class="btn"><i class="fas fa-save"></i> 保存</button>
            <a href="'.$_SERVER['PHP_SELF'].'" class="btn btn-warning"><i class="fas fa-times"></i> 取消</a>
        </form>
    </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/php/php.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/javascript/javascript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/css/css.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/htmlmixed/htmlmixed.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/xml/xml.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/sql/sql.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/python/python.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/clike/clike.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/shell/shell.min.js"></script>
    <script>
    var editor = CodeMirror.fromTextArea(document.getElementById("editor"), {
        lineNumbers: true,
        mode: "'.$mode.'",
        theme: "monokai",
        indentUnit: 4,
        indentWithTabs: false,
        lineWrapping: true
    });
    </script>
    </body></html>';
    exit;
}

function handleSave() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_GET['file']) || !isset($_POST['content'])) {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    
    $targetDir = $_SESSION['current_dir'];
    $file = $targetDir . DIRECTORY_SEPARATOR . $_GET['file'];
    
    if (file_put_contents($file, $_POST['content']) === false) {
        echo showToast('保存失败', 'error');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    echo showToast('保存成功', 'success');
    echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
    exit;
}

function handleMove() {
    if (!isset($_GET['file'])) {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    
    $targetDir = $_SESSION['current_dir'];
    $sourceFile = $targetDir . DIRECTORY_SEPARATOR . $_GET['file'];
    
    if (isset($_POST['destination'])) {
        $destination = $_POST['destination'];
        
        if (strpos($destination, '/') !== 0 && strpos($destination, ':') !== 1) {
            $destination = $targetDir . DIRECTORY_SEPARATOR . $destination;
        }
        
        $destDir = dirname($destination);
        if (!is_dir($destDir)) {
            echo showToast('目标目录不存在', 'error');
            echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    if (rename($sourceFile, $destination)) {
        echo showToast('移动成功', 'success');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
    } else {
        echo showToast('移动失败', 'error');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        }
        exit;
    }
    
    echo '<!DOCTYPE html><html><head>
    <title>移动文件</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    '.getCommonCSS().'
    </head><body>
    <div class="container">
    <div class="panel">
        <h2><i class="fas fa-arrows-alt"></i> 移动文件</h2>
        <p>当前文件: <strong>'.htmlspecialchars($_GET['file']).'</strong></p>
        <form method="post">
            <div class="form-group">
                <label for="destination"><i class="fas fa-folder-open"></i> 目标路径:</label>
                <input type="text" id="destination" name="destination" class="form-control" 
                placeholder="'.htmlspecialchars(dirname($targetDir).DIRECTORY_SEPARATOR.'new_location/'.$_GET['file']).'" required>
            </div>
            <button type="submit" class="btn"><i class="fas fa-check"></i> 确认移动</button>
            <a href="'.$_SERVER['PHP_SELF'].'" class="btn btn-warning"><i class="fas fa-times"></i> 取消</a>
        </form>
    </div>
    </div>
    </body></html>';
    exit;
}

function handleChangeDir() {
    if (!isset($_GET['dir'])) {
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    
    $newDir = $_GET['dir'];
    
    if (!is_dir($newDir)) {
        echo showToast('目录不存在', 'error');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    $_SESSION['current_dir'] = realpath($newDir);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

function handleNewFile() {
    if (isset($_POST['filename'])) {
        $targetDir = $_SESSION['current_dir'];
        $filename = $_POST['filename'];
        $filePath = $targetDir . DIRECTORY_SEPARATOR . $filename;
        
        if (file_exists($filePath)) {
            echo showToast('文件已存在', 'warning');
            echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    if (touch($filePath)) {
        echo showToast('文件创建成功', 'success');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
    } else {
        echo showToast('文件创建失败', 'error');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        }
        exit;
    }
    
    echo '<!DOCTYPE html><html><head>
    <title>新建文件</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    '.getCommonCSS().'
    </head><body>
    <div class="container">
    <div class="panel">
        <h2><i class="fas fa-file-circle-plus"></i> 新建文件</h2>
        <form method="post">
            <div class="form-group">
                <label for="filename"><i class="fas fa-file"></i> 文件名:</label>
                <input type="text" id="filename" name="filename" class="form-control" placeholder="example.txt" required>
            </div>
            <button type="submit" class="btn"><i class="fas fa-check"></i> 创建文件</button>
            <a href="'.$_SERVER['PHP_SELF'].'" class="btn btn-warning"><i class="fas fa-times"></i> 取消</a>
        </form>
    </div>
    </div>
    </body></html>';
    exit;
}

function handleNewFolder() {
    if (isset($_POST['foldername'])) {
        $targetDir = $_SESSION['current_dir'];
        $foldername = $_POST['foldername'];
        $folderPath = $targetDir . DIRECTORY_SEPARATOR . $foldername;
        
        if (file_exists($folderPath)) {
            echo showToast('文件夹已存在', 'warning');
            echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        exit;
    }
    
    if (mkdir($folderPath, 0755)) {
        echo showToast('文件夹创建成功', 'success');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
    } else {
        echo showToast('文件夹创建失败', 'error');
        echo '<script>setTimeout(() => window.location.href="'.$_SERVER['PHP_SELF'].'", 1500);</script>';
        }
        exit;
    }
    
    echo '<!DOCTYPE html><html><head>
    <title>新建文件夹</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    '.getCommonCSS().'
    </head><body>
    <div class="container">
    <div class="panel">
        <h2><i class="fas fa-folder-plus"></i> 新建文件夹</h2>
        <form method="post">
            <div class="form-group">
                <label for="foldername"><i class="fas fa-folder"></i> 文件夹名:</label>
                <input type="text" id="foldername" name="foldername" class="form-control" placeholder="新文件夹名称" required>
            </div>
            <button type="submit" class="btn"><i class="fas fa-check"></i> 创建文件夹</button>
            <a href="'.$_SERVER['PHP_SELF'].'" class="btn btn-warning"><i class="fas fa-times"></i> 取消</a>
        </form>
    </div>
    </div>
    </body></html>';
    exit;
}

function deleteDirectory($dir) {
    if (!is_dir($dir)) return;
    
    $files = array_diff(scandir($dir), array('.', '..'));
    foreach ($files as $file) {
        $path = $dir . '/' . $file;
        is_dir($path) ? deleteDirectory($path) : unlink($path);
    }
    rmdir($dir);
}

function formatSizeUnits($bytes) {
    if ($bytes >= 1073741824) {
        $bytes = number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        $bytes = number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        $bytes = number_format($bytes / 1024, 2) . ' KB';
    } elseif ($bytes > 1) {
        $bytes = $bytes . ' bytes';
    } elseif ($bytes == 1) {
        $bytes = $bytes . ' byte';
    } else {
        $bytes = '0 bytes';
    }
    return $bytes;
}

function getSystemInfo() {
    $info = '<div style="display: grid; gap: 20px;">';
    
    // 服务器信息
    $info .= '<div style="background: #f9fafb; padding: 15px; border-radius: 8px;">
        <h4 style="margin-top: 0; color: var(--primary-color); display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-server"></i> 服务器信息
        </h4>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 8px; font-weight: 600; width: 40%;">操作系统</td>
                <td style="padding: 8px;">'.php_uname('s').' '.php_uname('r').'</td>
            </tr>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 8px; font-weight: 600;">主机名</td>
                <td style="padding: 8px;">'.php_uname('n').'</td>
            </tr>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 8px; font-weight: 600;">架构</td>
                <td style="padding: 8px;">'.php_uname('m').'</td>
            </tr>
            <tr>
                <td style="padding: 8px; font-weight: 600;">Web服务器</td>
                <td style="padding: 8px;">'.($_SERVER['SERVER_SOFTWARE'] ?? '未知').'</td>
            </tr>
        </table>
    </div>';
    
    // PHP信息
    $info .= '<div style="background: #f9fafb; padding: 15px; border-radius: 8px;">
        <h4 style="margin-top: 0; color: var(--primary-color); display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-code"></i> PHP信息
        </h4>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 8px; font-weight: 600; width: 40%;">PHP版本</td>
                <td style="padding: 8px;">'.PHP_VERSION.'</td>
            </tr>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 8px; font-weight: 600;">运行方式</td>
                <td style="padding: 8px;">'.php_sapi_name().'</td>
            </tr>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 8px; font-weight: 600;">配置文件</td>
                <td style="padding: 8px;">'.php_ini_loaded_file().'</td>
            </tr>
            <tr>
                <td style="padding: 8px; font-weight: 600;">Zend引擎版本</td>
                <td style="padding: 8px;">'.zend_version().'</td>
            </tr>
        </table>
    </div>';
    
    // 系统资源
    $info .= '<div style="background: #f9fafb; padding: 15px; border-radius: 8px;">
        <h4 style="margin-top: 0; color: var(--primary-color); display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-memory"></i> 系统资源
        </h4>
        <table style="width: 100%; border-collapse: collapse;">';
    
    // 内存信息
    if (function_exists('memory_get_usage')) {
        $memoryUsage = memory_get_usage(true);
        $memoryPeak = memory_get_peak_usage(true);
        $memoryLimit = ini_get('memory_limit');
        $info .= '<tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 8px; font-weight: 600; width: 40%;">内存使用</td>
            <td style="padding: 8px;">'.formatSizeUnits($memoryUsage).' / '.$memoryLimit.'</td>
        </tr>
        <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 8px; font-weight: 600;">内存峰值</td>
            <td style="padding: 8px;">'.formatSizeUnits($memoryPeak).'</td>
        </tr>';
    }
    
    // 磁盘空间
    $currentDir = $_SESSION['current_dir'] ?? getcwd();
    if (function_exists('disk_free_space') && function_exists('disk_total_space')) {
        $freeSpace = disk_free_space($currentDir);
        $totalSpace = disk_total_space($currentDir);
        $usedSpace = $totalSpace - $freeSpace;
        $usedPercent = $totalSpace > 0 ? round(($usedSpace / $totalSpace) * 100, 2) : 0;
        
        $info .= '<tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 8px; font-weight: 600;">磁盘总空间</td>
            <td style="padding: 8px;">'.formatSizeUnits($totalSpace).'</td>
        </tr>
        <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 8px; font-weight: 600;">磁盘已用</td>
            <td style="padding: 8px;">'.formatSizeUnits($usedSpace).' ('.$usedPercent.'%)</td>
        </tr>
        <tr>
            <td style="padding: 8px; font-weight: 600;">磁盘可用</td>
            <td style="padding: 8px;">'.formatSizeUnits($freeSpace).'</td>
        </tr>';
    }
    
    $info .= '</table>
    </div>';
    
    // PHP配置
    $info .= '<div style="background: #f9fafb; padding: 15px; border-radius: 8px;">
        <h4 style="margin-top: 0; color: var(--primary-color); display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-cog"></i> PHP配置
        </h4>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 8px; font-weight: 600; width: 40%;">最大执行时间</td>
                <td style="padding: 8px;">'.ini_get('max_execution_time').' 秒</td>
            </tr>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 8px; font-weight: 600;">最大上传文件大小</td>
                <td style="padding: 8px;">'.ini_get('upload_max_filesize').'</td>
            </tr>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 8px; font-weight: 600;">POST最大大小</td>
                <td style="padding: 8px;">'.ini_get('post_max_size').'</td>
            </tr>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 8px; font-weight: 600;">最大输入变量数</td>
                <td style="padding: 8px;">'.ini_get('max_input_vars').'</td>
            </tr>
            <tr>
                <td style="padding: 8px; font-weight: 600;">时区</td>
                <td style="padding: 8px;">'.date_default_timezone_get().'</td>
            </tr>
        </table>
    </div>';
    
    // PHP扩展
    $info .= '<div style="background: #f9fafb; padding: 15px; border-radius: 8px;">
        <h4 style="margin-top: 0; color: var(--primary-color); display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-puzzle-piece"></i> PHP扩展
        </h4>
        <div style="display: flex; flex-wrap: wrap; gap: 8px;">';
    
    $extensions = get_loaded_extensions();
    sort($extensions);
    foreach ($extensions as $ext) {
        $info .= '<span style="background: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; border: 1px solid #e5e7eb;">'.$ext.'</span>';
    }
    
    $info .= '</div>
    </div>';
    
    // 环境变量
    $info .= '<div style="background: #f9fafb; padding: 15px; border-radius: 8px;">
        <h4 style="margin-top: 0; color: var(--primary-color); display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-info-circle"></i> 环境信息
        </h4>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 8px; font-weight: 600; width: 40%;">当前目录</td>
                <td style="padding: 8px; word-break: break-all;">'.htmlspecialchars($_SESSION['current_dir'] ?? getcwd()).'</td>
            </tr>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 8px; font-weight: 600;">脚本路径</td>
                <td style="padding: 8px; word-break: break-all;">'.htmlspecialchars(__FILE__).'</td>
            </tr>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 8px; font-weight: 600;">服务器IP</td>
                <td style="padding: 8px;">'.($_SERVER['SERVER_ADDR'] ?? '未知').'</td>
            </tr>
            <tr>
                <td style="padding: 8px; font-weight: 600;">客户端IP</td>
                <td style="padding: 8px;">'.($_SERVER['REMOTE_ADDR'] ?? '未知').'</td>
            </tr>
        </table>
    </div>';
    
    $info .= '</div>';
    return $info;
}

function isDirEditable($dir, $currentDir) {
    // 检查目录是否存在
    if (!is_dir($dir)) {
        return false;
    }
    
    // 规范化路径用于比较
    $realDir = realpath($dir);
    $realCurrentDir = realpath($currentDir);
    
    // 如果realpath失败，使用原始路径
    if ($realDir === false) {
        $realDir = $dir;
    }
    if ($realCurrentDir === false) {
        $realCurrentDir = $currentDir;
    }
    
    // 统一路径分隔符用于比较
    $realDir = str_replace('\\', '/', $realDir);
    $realCurrentDir = str_replace('\\', '/', $realCurrentDir);
    
    // 如果是当前目录或其子目录，默认可编辑
    if ($realDir === $realCurrentDir || strpos($realDir . '/', $realCurrentDir . '/') === 0) {
        return true;
    }
    
    // 检查目录是否可读和可写
    // 尝试读取目录内容
    if (!is_readable($dir)) {
        return false;
    }
    
    // 尝试写入测试（通过检查是否可写）
    if (!is_writable($dir)) {
        return false;
    }
    
    return true;
}

function getFileIcon($file, $isDir = false) {
    if ($isDir) {
        return '<i class="fas fa-folder file-icon" style="color: #f59e0b;"></i>';
    }
    
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $iconMap = [
        'php' => 'fa-code', 'html' => 'fa-code', 'css' => 'fa-code', 'js' => 'fa-code',
        'jpg' => 'fa-image', 'jpeg' => 'fa-image', 'png' => 'fa-image', 'gif' => 'fa-image', 'svg' => 'fa-image',
        'pdf' => 'fa-file-pdf', 'doc' => 'fa-file-word', 'docx' => 'fa-file-word',
        'xls' => 'fa-file-excel', 'xlsx' => 'fa-file-excel',
        'zip' => 'fa-file-archive', 'rar' => 'fa-file-archive', '7z' => 'fa-file-archive',
        'mp3' => 'fa-file-audio', 'wav' => 'fa-file-audio', 'mp4' => 'fa-file-video',
        'txt' => 'fa-file-alt', 'md' => 'fa-file-alt',
    ];
    
    $icon = isset($iconMap[$ext]) ? $iconMap[$ext] : 'fa-file';
    $color = [
        'fa-code' => '#3b82f6',
        'fa-image' => '#10b981',
        'fa-file-pdf' => '#ef4444',
        'fa-file-word' => '#2563eb',
        'fa-file-excel' => '#10b981',
        'fa-file-archive' => '#f59e0b',
        'fa-file-audio' => '#8b5cf6',
        'fa-file-video' => '#ec4899',
        'fa-file-alt' => '#6b7280',
        'fa-file' => '#9ca3af'
    ];
    
    $iconColor = isset($color[$icon]) ? $color[$icon] : '#9ca3af';
    return '<i class="fas '.$icon.' file-icon" style="color: '.$iconColor.';"></i>';
}

function showToast($message, $type = 'success') {
    $icons = [
        'success' => 'fa-check-circle',
        'error' => 'fa-exclamation-circle',
        'warning' => 'fa-exclamation-triangle',
        'info' => 'fa-info-circle'
    ];
    $icon = isset($icons[$type]) ? $icons[$type] : $icons['info'];
    return '<script>
    function showToast() {
        const toast = document.createElement("div");
        toast.className = "toast '.$type.'";
        toast.innerHTML = \'<i class="fas '.$icon.'"></i><span>'.htmlspecialchars($message, ENT_QUOTES).'</span>\';
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.animation = "slideInRight 0.3s ease reverse";
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    showToast();
    </script>';
}
?>

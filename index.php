<?php
require_once 'DataManager.php';
$dataManager = new DataManager();

// --- ОБРАБОТКА POST ЗАПРОСОВ (СОЗДАНИЕ И РЕДАКТИРОВАНИЕ) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // --- Создание ---
    if ($action === 'create_contact') {
        $dataManager->addContact($_POST);
        header('Location: index.php?page=contacts'); exit;
    }
    if ($action === 'create_deal') {
        $dataManager->addDeal($_POST);
        header('Location: index.php?page=deals'); exit;
    }

    // --- Редактирование ---
    if ($action === 'update_contact') {
        $dataManager->updateContact($_POST['id'], $_POST);
        header('Location: index.php?page=contacts&id=' . $_POST['id']); exit;
    }
    if ($action === 'update_deal') {
        $dataManager->updateDeal($_POST['id'], $_POST);
        header('Location: index.php?page=deals&id=' . $_POST['id']); exit;
    }
}

// --- ОБРАБОТКА GET ЗАПРОСОВ (НАВИГАЦИЯ, УДАЛЕНИЕ) ---
$page = $_GET['page'] ?? 'contacts';
$action = $_GET['action'] ?? 'list'; 
$selectedId = $_GET['id'] ?? null;

if ($action === 'delete' && $selectedId) {
    if ($page === 'contacts') {
        $dataManager->deleteContactById($selectedId);
        header('Location: index.php?page=contacts'); exit;
    }
    if ($page === 'deals') {
        $dataManager->deleteDealById($selectedId);
        header('Location: index.php?page=deals'); exit;
    }
}

// --- ПОЛУЧЕНИЕ ДАННЫХ ДЛЯ ОТОБРАЖЕНИЯ ---
$listItems = ($page === 'contacts') ? $dataManager->getAllContacts() : $dataManager->getAllDeals();
$listTitle = ($page === 'contacts') ? 'Контакты' : 'Сделки';

if ($selectedId === null && $action === 'list' && !empty($listItems)) {
    $selectedId = $listItems[0]['id'];
}

$selectedItem = null;
if ($selectedId !== null) {
    $selectedItem = ($page === 'contacts') ? $dataManager->getContactById($selectedId) : $dataManager->getDealById($selectedId);
}
?>
<!DOCTYPE html>
<html lang="ru"><head><meta charset="UTF-8"><title>CRM Система</title><link rel="stylesheet" href="style.css"></head><body>
<div class="knowledge-base">
    <!-- КОЛОНКА 1: МЕНЮ -->
    <div class="column">
        <h2>Меню</h2>
        <ul>
            <li class="<?= $page === 'deals' ? 'active' : '' ?>"><a href="index.php?page=deals">Сделки</a></li>
            <li class="<?= $page === 'contacts' ? 'active' : '' ?>"><a href="index.php?page=contacts">Контакты</a></li>
        </ul>
    </div>
    <!-- КОЛОНКА 2: СПИСОК -->
    <div class="column">
        <h2><?= $listTitle ?></h2>
        <div class="action-buttons"><a href="index.php?page=<?= $page ?>&action=create">Создать новый</a></div>
        <ul>
            <?php foreach ($listItems as $item):
                $displayName = ($page === 'contacts') ? $item['first_name'] . ' ' . $item['last_name'] : $item['name'];
            ?>
                <li class="<?= $item['id'] == $selectedId ? 'active' : '' ?>">
                    <div class="list-item">
                        <a class="item-name" href="index.php?page=<?= $page ?>&id=<?= $item['id'] ?>"><?= htmlspecialchars($displayName) ?></a>
                        <a class="delete-link" href="index.php?page=<?= $page ?>&action=delete&id=<?= $item['id'] ?>" onclick="return confirm('Вы уверены, что хотите удалить этот элемент?');">&times;</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <!-- КОЛОНКА 3: СОДЕРЖИМОЕ, ФОРМА СОЗДАНИЯ ИЛИ ФОРМА РЕДАКТИРОВАНИЯ -->
    <div class="column">
        <?php if ($action === 'create'): /* --- ФОРМА СОЗДАНИЯ --- */ ?>
            <h2>Создание: <?= $page === 'contacts' ? 'Контакт' : 'Сделка' ?></h2>
            <?php if ($page === 'contacts'): ?>
                <form method="POST"><input type="hidden" name="action" value="create_contact"><div class="form-group"><label>Имя:</label><input type="text" name="first_name" required></div><div class="form-group"><label>Фамилия:</label><input type="text" name="last_name" required></div><button type="submit">Создать контакт</button></form>
            <?php else: ?>
                <form method="POST"><input type="hidden" name="action" value="create_deal"><div class="form-group"><label>Наименование:</label><input type="text" name="name" required></div><div class="form-group"><label>Сумма:</label><input type="number" name="amount" required></div><button type="submit">Создать сделку</button></form>
            <?php endif; ?>

        <?php elseif ($action === 'edit' && $selectedItem): /* --- ФОРМА РЕДАКТИРОВАНИЯ --- */ ?>
            <h2>Редактирование: <?= $page === 'contacts' ? 'Контакт' : 'Сделка' ?></h2>
            <?php if ($page === 'contacts'): ?>
                <form method="POST">
                    <input type="hidden" name="action" value="update_contact">
                    <input type="hidden" name="id" value="<?= $selectedItem['id'] ?>">
                    <div class="form-group"><label>Имя:</label><input type="text" name="first_name" value="<?= htmlspecialchars($selectedItem['first_name']) ?>" required></div>
                    <div class="form-group"><label>Фамилия:</label><input type="text" name="last_name" value="<?= htmlspecialchars($selectedItem['last_name']) ?>" required></div>
                    <button type="submit">Сохранить изменения</button>
                </form>
            <?php else: // Форма редактирования сделки ?>
                <form method="POST">
                    <input type="hidden" name="action" value="update_deal">
                    <input type="hidden" name="id" value="<?= $selectedItem['id'] ?>">
                    <div class="form-group"><label>Наименование:</label><input type="text" name="name" value="<?= htmlspecialchars($selectedItem['name']) ?>" required></div>
                    <div class="form-group"><label>Сумма:</label><input type="number" name="amount" value="<?= $selectedItem['amount'] ?>" required></div>
                    <div class="form-group">
                        <label>Связанные контакты:</label>
                        <div class="checkbox-list">
                            <?php
                            $allContacts = $dataManager->getAllContacts();
                            foreach ($allContacts as $contact):
                                $isChecked = in_array($contact['id'], $selectedItem['contact_ids']);
                            ?>
                                <div><input type="checkbox" name="contact_ids[]" value="<?= $contact['id'] ?>" <?= $isChecked ? 'checked' : '' ?>> <?= htmlspecialchars($contact['first_name'] . ' ' . $contact['last_name']) ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <button type="submit">Сохранить изменения</button>
                </form>
            <?php endif; ?>

        <?php elseif ($selectedItem): /* --- ПРОСМОТР ДЕТАЛЕЙ --- */ ?>
            <h2>Содержимое <a class="edit-link" href="index.php?page=<?= $page ?>&action=edit&id=<?= $selectedItem['id'] ?>">Редактировать</a></h2>
            <table>
                <?php if ($page === 'contacts'): ?>
                    <tr><td>id контакта</td><td><?= $selectedItem['id'] ?></td></tr><tr><td>Имя</td><td><?= htmlspecialchars($selectedItem['first_name']) ?></td></tr><tr><td>Фамилия</td><td><?= htmlspecialchars($selectedItem['last_name']) ?></td></tr>
                    <?php
                    $relatedDeals = $dataManager->getDealsByContactId($selectedItem['id']);
                    foreach ($relatedDeals as $deal):?>
                        <tr><td>id сделки: <?= $deal['id'] ?></td><td><?= htmlspecialchars($deal['name']) ?></td></tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td>id сделки</td><td><?= $selectedItem['id'] ?></td></tr><tr><td>Наименование</td><td><?= htmlspecialchars($selectedItem['name']) ?></td></tr><tr><td>Сумма</td><td><?= $selectedItem['amount'] ?></td></tr>
                    <?php
                    foreach ($selectedItem['contact_ids'] as $contactId):
                        $contact = $dataManager->getContactById($contactId);
                        if ($contact):?>
                            <tr><td>id контакта: <?= $contact['id'] ?></td><td><?= htmlspecialchars($contact['first_name'] . ' ' . $contact['last_name']) ?></td></tr>
                        <?php endif;
                    endforeach; ?>
                <?php endif; ?>
            </table>
        <?php else: ?><p>Элемент не найден или был удален.</p><?php endif; ?>
    </div>
</div>
</body></html>
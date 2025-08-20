<?php
class DataManager {
    private $dataFile = 'data.json';
    private $data;

    public function __construct() {
        // При создании объекта сразу читаем данные из файла
        $json = file_get_contents($this->dataFile);
        $this->data = json_decode($json, true);
    }

    // Метод для сохранения данных обратно в файл
    private function saveData() {
        $json = json_encode($this->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($this->dataFile, $json);
    }

    // --- Методы для работы с Контактами ---

    public function getAllContacts() {
        return $this->data['contacts'];
    }

    public function getContactById($id) {
        foreach ($this->data['contacts'] as $contact) {
            if ($contact['id'] == $id) {
                return $contact;
            }
        }
        return null;
    }

    // --- Методы для работы со Сделками ---

    public function getAllDeals() {
        return $this->data['deals'];
    }

    public function getDealById($id) {
        foreach ($this->data['deals'] as $deal) {
            if ($deal['id'] == $id) {
                return $deal;
            }
        }
        return null;
    }
    
    // --- Методы для получения связанных данных ---
    
    public function getDealsByContactId($contactId) {
        $deals = [];
        // В реальном проекте это было бы неэффективно, но для теста сойдет
        foreach($this->data['deals'] as $deal) {
            if(in_array($contactId, $deal['contact_ids'])) {
                $deals[] = $deal;
            }
        }
        return $deals;
    }

        // Вспомогательный метод для генерации нового уникального ID
    private function getNextId($collection) {
        $maxId = 0;
        foreach ($this->data[$collection] as $item) {
            if ($item['id'] > $maxId) {
                $maxId = $item['id'];
            }
        }
        return $maxId + 1;
    }
    
    // Метод для добавления нового контакта
    public function addContact($contactData) {
        $newContact = [
            'id' => $this->getNextId('contacts'),
            'first_name' => $contactData['first_name'],
            'last_name' => $contactData['last_name']
        ];
        
        $this->data['contacts'][] = $newContact;
        $this->saveData(); // Сохраняем изменения в файл
    }

    // Метод для добавления новой сделки
    public function addDeal($dealData) {
        $newDeal = [
            'id' => $this->getNextId('deals'),
            'name' => $dealData['name'],
            'amount' => (int)$dealData['amount'], // Убедимся, что сумма - это число
            'contact_ids' => [] // При создании сделки она пока без контактов
        ];

        $this->data['deals'][] = $newDeal;
        $this->saveData(); // Сохраняем изменения в файл
    }

    // Метод для удаления контакта по ID
    public function deleteContactById($id) {
        // 1. Убираем ID этого контакта из всех сделок
        foreach ($this->data['deals'] as &$deal) { // & - ссылка, чтобы изменять массив напрямую
            $key = array_search($id, $deal['contact_ids']);
            if ($key !== false) {
                unset($deal['contact_ids'][$key]);
            }
        }
        unset($deal); // Уничтожаем ссылку

        // 2. Находим и удаляем сам контакт
        foreach ($this->data['contacts'] as $key => $contact) {
            if ($contact['id'] == $id) {
                unset($this->data['contacts'][$key]);
                break; // Выходим из цикла, т.к. контакт найден
            }
        }

        // 3. Переиндексируем массив, чтобы не было "дыр" в ключах
        $this->data['contacts'] = array_values($this->data['contacts']);
        $this->saveData();
    }

    // Метод для удаления сделки по ID
    public function deleteDealById($id) {
        // Находим и удаляем сделку
        foreach ($this->data['deals'] as $key => $deal) {
            if ($deal['id'] == $id) {
                unset($this->data['deals'][$key]);
                break;
            }
        }
        
        // Переиндексируем массив
        $this->data['deals'] = array_values($this->data['deals']);
        $this->saveData();
    }

    // Метод для обновления контакта
    public function updateContact($id, $updateData) {
        // Находим контакт по ID и обновляем его данные
        foreach ($this->data['contacts'] as &$contact) { // & - ссылка для изменения
            if ($contact['id'] == $id) {
                $contact['first_name'] = $updateData['first_name'];
                $contact['last_name'] = $updateData['last_name'];
                break;
            }
        }
        unset($contact); // Уничтожаем ссылку
        $this->saveData();
    }

    // Метод для обновления сделки
    public function updateDeal($id, $updateData) {
        // Находим сделку по ID и обновляем ее данные
        foreach ($this->data['deals'] as &$deal) {
            if ($deal['id'] == $id) {
                $deal['name'] = $updateData['name'];
                $deal['amount'] = (int)$updateData['amount'];
                
                // Обновляем список связанных контактов.
                // Если из формы пришел массив 'contact_ids', берем его. Если нет - оставляем пустой массив.
                $deal['contact_ids'] = isset($updateData['contact_ids']) ? $updateData['contact_ids'] : [];
                
                break;
            }
        }
        unset($deal);
        $this->saveData();
    }
    
}
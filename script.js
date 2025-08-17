// Ждем, пока вся HTML-страница загрузится, и только потом выполняем код
document.addEventListener('DOMContentLoaded', () => {

    // Находим наши три колонки по их id
    const themesContainer = document.getElementById('themes');
    const subthemesContainer = document.getElementById('subthemes');
    const contentElement = document.getElementById('content').querySelector('p');
    
    // --- ОБРАБОТЧИК КЛИКА НА ТЕМУ ---
    themesContainer.addEventListener('click', (event) => {
        // Мы вешаем один обработчик на всю колонку, но реагируем, только если кликнули на элемент <li>
        if (event.target.tagName === 'LI') {
            const selectedThemeName = event.target.textContent.trim();

            // 1. Убираем подсветку со всех тем
            themesContainer.querySelectorAll('li').forEach(li => li.classList.remove('active'));
            // 2. Подсвечиваем ту, на которую кликнули
            event.target.classList.add('active');

            // 3. Обновляем список подтем
            const subthemesList = subthemesContainer.querySelector('ul');
            subthemesList.innerHTML = ''; // Полностью очищаем старый список подтем
            
            const subthemesForSelectedTheme = Object.keys(knowledgeBaseData[selectedThemeName]);

            subthemesForSelectedTheme.forEach((subthemeName, index) => {
                const li = document.createElement('li');
                li.textContent = subthemeName;
                subthemesList.appendChild(li);

                // По ТЗ, при смене темы нужно выбрать первую подтему
                if (index === 0) {
                    li.classList.add('active');
                    // И сразу обновить содержимое
                    contentElement.textContent = knowledgeBaseData[selectedThemeName][subthemeName];
                }
            });
        }
    });

    // --- ОБРАБОТЧИК КЛИКА НА ПОДТЕМУ ---
    subthemesContainer.addEventListener('click', (event) => {
        if (event.target.tagName === 'LI') {
            const selectedSubthemeName = event.target.textContent.trim();
            // Находим активную тему, чтобы знать, откуда брать данные
            const activeThemeName = themesContainer.querySelector('li.active').textContent.trim();

            // 1. Убираем подсветку со всех подтем
            subthemesContainer.querySelectorAll('li').forEach(li => li.classList.remove('active'));
            // 2. Подсвечиваем нажатую
            event.target.classList.add('active');

            // 3. Обновляем содержимое
            contentElement.textContent = knowledgeBaseData[activeThemeName][selectedSubthemeName];
        }
    });
});
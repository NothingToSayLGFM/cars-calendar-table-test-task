# Cars Calendar

## Як запустити

Потрiбен Docker та Node.js. Версія Node.js вказана в .nvmrc файлі.

1. Клонувати репозиторiй та перейти в папку проекту:

```
git clone <url>
cd cars-calendar-test-task
```

і скачати з відси https://drive.google.com/file/d/1REbpgiX5-fz4qd2G37DMVruZSCQjlBPw/view?usp=sharing дамп бази данних
та вставити його у корінь проекту

2. Запустити контейнери (бекенд + бд):

```
docker compose up -d --build
```

Пiсля першого запуску MySQL автоматично iмпортує дамп з файлу db.sql. Це може зайняти кiлька хвилин.

3. Встановити залежностi бекенда:

```
docker-compose exec php composer install
```

4. Встановити залежностi фронтенда та запустити dev-сервер:

```
cd frontend
npm install
npm run dev
```

5. Вiдкрити в браузерi http://localhost:5173

Бекенд API доступний на http://localhost:8080. Фронтенд проксирує запити /api туди автоматично.

## API

GET /api/report/monthly?year=2023&month=1&page=1&limit=20 - звiт за мiсяць
GET /api/report/years - список доступних рокiв

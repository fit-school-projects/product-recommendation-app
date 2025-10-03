# VWM App - Collaborative searching / filtering

### How to set-up backend
- `git clone`
- `cd vwm_app/server`
- `docker-compose build`
- `docker-compose up -d`
- install/update dependencies: `docker exec -it <php_container_name> composer install`
- migrate database
- load fixtures
- server API is running here: http://localhost:8080/api/
- API documentation is running here: http://localhost:8080/api/doc
- adminer is running here: http://localhost:8081/

### Symfony App (backend) Commands
- Symfony command structure : `docker exec -it <php_container_name> php bin/console make:entity`
- Migrate Database: `docker exec -it <php_container_name> php bin/console doctrine:migrations:migrate`
- Load Fixtures: `docker exec -it <php_container_name> php bin/console doctrine:fixtures:load`
  - And yes, purge the database

### Adminer login
- System: PostgreSQL
- Server: database
- Username: dev
- Password: pass
- (optional) Database: devdb

### React
- `cd client`
- `npm install`
- `npm run build`

Pro development lze spustit:
- `npm start`
- pak dev-client běží na :3000

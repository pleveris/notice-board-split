# NoticeBoard

## Requirements

To run the project, make sure you have the following installed:

- **Docker**
- **Docker Compose**

You can check the exact project requirements in the file [`./docker-compose.yaml`](./docker-compose.yaml).

## Development Environment Setup

1. Navigate to the project directory:
   ```bash
   cd path/to/project
   ```

2. Copy the local override file:
   ```bash
   cp docker-compose.override.dist.yaml docker-compose.override.yaml
   ```

3. Build and run the containers:
   ```bash
   ./start-dev.sh
   ```

4. Update your system hosts file (add `sf.dev`), or alternatively, access the project via `localhost:8080`:

   ```bash
   sudo echo "127.0.0.1 sf.dev" >> /etc/hosts
   ```

5. Connect to the PHP container:
   ```bash
   ./backend.sh
   ```

   Then, inside the container, run the following commands:

   ```bash
   composer install
   bin/console doctrine:migrations:migrate
   bin/console lexik:jwt:generate-keypair
   bin/console assets:install --symlink
   ```

   The project should now be available at:  
   **[http://localhost:8080](http://localhost:8080)**

## Running Tests

To set up and run the test suite, execute the following inside the PHP container:

```bash
php bin/console doctrine:database:create --env=test
php bin/console doctrine:schema:create --env=test
vendor/bin/behat
```

## API Documentation

Once the project is running, you can view the API documentation at:  
**[http://localhost:8080/api/doc](http://localhost:8080/api/doc)**

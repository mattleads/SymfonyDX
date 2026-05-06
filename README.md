# The Power of Dev Containers: Symfony 7.4 + FrankenPHP

This project demonstrates how to move beyond manual local setup into a perfectly replicated, executable development environment.

## The Dev Container Advantage

A Dev Container (Development Container) shifts the definition of your environment from a local `README.md` file to an executable `devcontainer.json` specification. Instead of asking a new team member to install PHP, Composer and specific C extensions on their Mac or Windows machine, the IDE automatically builds a container and injects a headless backend into it. Your code, your terminal and your debugger all live inside this isolated, perfectly replicated Linux environment.

## Key Technical Concepts

### Rootless Security and File Permissions
Historically, Docker runs as the root user. When a root-owned container writes log or cache files to a mounted volume, your local host user cannot modify or delete them. This led to the infamous `chmod -R 777 var/` workaround.

This project utilizes **Rootless Containers**, running the container engine entirely within your user namespace. By leveraging configuration flags like `--userns=keep-id`, the user inside the container maps seamlessly back to your non-privileged local user. Files created by Symfony inside the container are natively owned by you on your host machine.

### FrankenPHP vs. PHP-FPM
In Symfony 7.4, the ecosystem heavily recommends **FrankenPHP**. Written in Go, it replaces the traditional Nginx + PHP-FPM stack with a single, highly performant binary. It offers automatic HTTPS, early hints and a persistent worker mode that keeps your Symfony application booted in memory, yielding response times that rival Node.js or Go applications.

---

## Getting Started

1. **Clone the repository.**
   ```bash
    git clone https://github.com/mattleads/symfonydx.git
   ```
2. **Open in VSCode or JetBrains PHPStorm.**
3. **Reopen in Container:** The IDE will detect the `.devcontainer` folder and build the environment automatically.

## Practical Example: Modern Symfony API

The environment is pre-configured with a user registration endpoint that demonstrates modern Symfony 7.4 practices:

*   **Endpoint:** `POST /api/register`
*   **Key Feature:** Uses `#[MapRequestPayload]` for automatic JSON-to-DTO deserialization and validation.

### Usage Example (Successful Request)

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "dev@example.com",
    "password": "SecurePassword123"
  }'
```

**Response (201 Created):**
```json
{
  "status": "success",
  "message": "User dev@example.com successfully registered."
}
```

### Validation Example (Error)

The environment automatically handles validation via the `UserRegistrationDto`.

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "invalid-email",
    "password": "123"
  }'
```

**Response (422 Unprocessable Entity):**
The response will contain a detailed RFC-7807 compliant error object listing the email and password violations.


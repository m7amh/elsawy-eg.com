# Contributing to Al Sawy Platform

First off, thank you for considering contributing to the Al Sawy Waterproofing & Thermal Insulation Web Engine! It's people like you that make it a great tool.

## Code of Conduct

By participating in this project, you are expected to uphold a welcoming, inclusive, and harassment-free environment for all contributors.

## How Can I Contribute?

### Reporting Bugs
- Ensure the bug was not already reported by searching on GitHub under [Issues](https://github.com/).
- If you're unable to find an open issue addressing the problem, open a new one.
- Include a **clear title and description**, as much relevant information as possible, and a **code sample or test case** demonstrating the expected behavior that is not occurring.

### Suggesting Enhancements
- Open an Issue with the tag `enhancement`.
- Clearly explain the use case, why this feature would be useful, and possible implementation strategies.

### Pull Requests (PRs)
1. Fork the repo and create your branch from `main`.
2. Ensure your code follows the **PSR-12** PHP Coding Style Guide.
3. Write clean, readable code and maintain backwards compatibility with PHP 8.0+.
4. Ensure all database queries use PDO prepared statements.
5. Update documentation and `README.md` if your change affects configuration or APIs.
6. Commit using [Conventional Commits](https://www.conventionalcommits.org/):
   - `feat: Add new visitor analytics chart`
   - `fix: Fix CSRF token validation on contact form`
   - `docs: Update installation guide for Docker`
   - `refactor: Optimize SEO schema generator`

## Development Workflow

1. Clone your fork:
   ```bash
   git clone https://github.com/YOUR_USERNAME/al-sawy-platform.git
   ```
2. Create a feature branch:
   ```bash
   git checkout -b feature/my-new-feature
   ```
3. Test locally using PHP or Docker:
   ```bash
   docker-compose up -d
   ```
4. Push your branch:
   ```bash
   git push origin feature/my-new-feature
   ```
5. Submit a Pull Request targeting `main`.

# Contributing to MyAirdrop

Thank you for your interest in contributing to MyAirdrop! This document provides guidelines and information for contributors.

## 🚀 Getting Started

### Prerequisites
- PHP 8.1 or higher
- Composer
- Node.js & npm
- MySQL/PostgreSQL
- Git

### Development Setup
1. Fork the repository
2. Clone your fork: `git clone https://github.com/yourusername/myairdrop.git`
3. Install dependencies: `composer install && npm install`
4. Copy `.env.example` to `.env` and configure
5. Run migrations: `php artisan migrate`
6. Start development server: `php artisan serve`

## 📋 Contribution Guidelines

### Code Style
- Follow PSR-12 coding standards
- Use meaningful variable and function names
- Add comments for complex logic
- Keep functions focused and small

### Git Workflow
1. Create a feature branch: `git checkout -b feature/amazing-feature`
2. Make your changes
3. Add tests if applicable
4. Commit with clear messages: `git commit -m "Add amazing feature"`
5. Push to your fork: `git push origin feature/amazing-feature`
6. Create a Pull Request

### Commit Message Format
```
type(scope): description

[optional body]

[optional footer]
```

Types:
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation changes
- `style`: Code style changes
- `refactor`: Code refactoring
- `test`: Adding tests
- `chore`: Maintenance tasks

Example:
```
feat(wallet): add Solana wallet import functionality

- Add support for Base58 private key format
- Implement Ed25519 keypair validation
- Update wallet service with new import method

Closes #123
```

## 🔍 Areas for Contribution

### High Priority
- [ ] Additional blockchain support (Bitcoin, Polygon, BSC)
- [ ] Enhanced security features
- [ ] API endpoints for mobile apps
- [ ] Comprehensive testing suite
- [ ] Performance optimizations

### Medium Priority
- [ ] Import/export functionality improvements
- [ ] Advanced airdrop tracking features
- [ ] Multi-language support
- [ ] Enhanced UI/UX improvements
- [ ] Documentation improvements

### Low Priority
- [ ] Additional wallet formats support
- [ ] Integration with external APIs
- [ ] Advanced analytics
- [ ] Notification system
- [ ] Mobile app companion

## 🧪 Testing

### Running Tests
```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

### Writing Tests
- Write tests for new features
- Follow existing test patterns
- Test both happy path and edge cases
- Mock external dependencies

Example test:
```php
public function test_wallet_generation_creates_valid_ethereum_wallet()
{
    $service = new WalletGeneratorService();
    $wallet = $service->generateWallet('EVM');
    
    $this->assertArrayHasKey('address', $wallet);
    $this->assertArrayHasKey('private_key', $wallet);
    $this->assertStringStartsWith('0x', $wallet['address']);
    $this->assertEquals(42, strlen($wallet['address']));
}
```

## 🐛 Bug Reports

### Before Submitting
1. Check existing issues
2. Reproduce the bug
3. Gather relevant information

### Bug Report Template
```markdown
**Bug Description**
A clear description of the bug.

**Steps to Reproduce**
1. Go to '...'
2. Click on '...'
3. See error

**Expected Behavior**
What you expected to happen.

**Actual Behavior**
What actually happened.

**Environment**
- OS: [e.g., Windows 11]
- PHP: [e.g., 8.1.0]
- Laravel: [e.g., 10.0]
- Browser: [e.g., Chrome 120]

**Additional Context**
Screenshots, logs, or other relevant information.
```

## 💡 Feature Requests

### Feature Request Template
```markdown
**Feature Description**
A clear description of the feature you'd like to see.

**Problem Statement**
What problem does this solve?

**Proposed Solution**
How should this feature work?

**Alternatives Considered**
Other solutions you've considered.

**Additional Context**
Mockups, examples, or other relevant information.
```

## 🔐 Security

### Reporting Security Issues
- **DO NOT** create public issues for security vulnerabilities
- Email security issues to: security@yourproject.com
- Include detailed steps to reproduce
- We'll acknowledge within 48 hours

### Security Guidelines
- Always validate user input
- Use encrypted storage for sensitive data
- Follow Laravel security best practices
- Keep dependencies updated

## 📖 Documentation

### Contributing to Docs
- Update README.md for user-facing changes
- Update DEVELOPMENT.md for developer changes
- Add inline code comments
- Update API documentation

### Documentation Style
- Use clear, concise language
- Include code examples
- Provide context and reasoning
- Keep it up to date

## 🎨 UI/UX Guidelines

### Design Principles
- Clean and modern interface
- Responsive design (mobile-first)
- Accessibility (WCAG 2.1 AA)
- Consistent with Filament design system

### CSS/Styling
- Use Tailwind CSS classes
- Follow existing patterns
- Test on multiple screen sizes
- Consider dark/light theme support

## 📦 Dependencies

### Adding New Dependencies
1. Justify the need
2. Check license compatibility
3. Consider bundle size impact
4. Update documentation

### Updating Dependencies
1. Test thoroughly
2. Check for breaking changes
3. Update lock files
4. Document any changes needed

## 🚀 Release Process

### Versioning
We follow [Semantic Versioning](https://semver.org/):
- Major: Breaking changes
- Minor: New features (backward compatible)
- Patch: Bug fixes (backward compatible)

### Release Checklist
- [ ] All tests pass
- [ ] Documentation updated
- [ ] CHANGELOG.md updated
- [ ] Version bumped
- [ ] Tagged release
- [ ] Release notes written

## 🤝 Code of Conduct

### Our Standards
- Be respectful and inclusive
- Welcome newcomers
- Provide constructive feedback
- Focus on what's best for the project

### Unacceptable Behavior
- Harassment or discrimination
- Trolling or insulting comments
- Personal attacks
- Publishing private information

### Enforcement
Violations may result in:
1. Warning
2. Temporary ban
3. Permanent ban

Report issues to: conduct@yourproject.com

## 📞 Getting Help

### Communication Channels
- GitHub Issues: Bug reports and feature requests
- Discord: [Join our server](https://discord.gg/yourserver)
- Email: help@yourproject.com

### Before Asking for Help
1. Check documentation
2. Search existing issues
3. Try debugging yourself
4. Provide context when asking

## 🏆 Recognition

### Contributors
All contributors will be:
- Listed in CONTRIBUTORS.md
- Mentioned in release notes
- Given credit in documentation

### Contribution Types
We recognize all types of contributions:
- Code contributions
- Documentation improvements
- Bug reports
- Feature suggestions
- Community support
- Testing and feedback

---

Thank you for contributing to MyAirdrop! Your efforts help make crypto wallet management accessible to everyone. 🚀

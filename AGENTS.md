# VendorHub — Project Instructions

## Project Overview

VendorHub is an existing Laravel e-commerce application with a customer storefront, an admin panel, and a REST API.

The backend has already been implemented and tested. The current development phase focuses on improving the frontend and user experience while preserving existing backend functionality.

## Technical Stack

- Laravel and PHP
- MySQL
- Laravel Blade
- Tailwind CSS
- Alpine.js
- Vite
- Laravel Breeze
- Laravel Sanctum
- PHPUnit

Inspect the installed versions and existing configuration before implementation.

## Architecture and Constraints

- Preserve the existing architecture and business logic.
- Preserve existing route names, model names, method names, and database structures.
- Do not modify controllers, models, services, policies, middleware, migrations, API endpoints, or tests without explicit approval.
- If a frontend requirement needs a backend change, explain the reason and request approval first.
- Do not introduce new frameworks or dependencies without approval.
- Avoid unnecessary abstractions and overengineering.

## UI and UX Requirements

- Create a clean, modern, professional, and responsive interface.
- Maintain consistent colors, typography, spacing, and component styles.
- Provide appropriate customer and admin navigation.
- Use reusable Blade components where appropriate.
- Preserve existing forms, validation, CSRF protection, and authorization behavior.
- Display validation errors, flash messages, and empty states.
- Ensure interactive elements are accessible and functional.
- Do not introduce fake statistics, placeholder functionality, or unsupported features.
- Prioritize simplicity and usability over excessive animations and decoration.

## Security and Data Protection

- Never expose secrets or credentials.
- Do not read or modify the actual .env file unless explicitly authorized.
- Do not weaken authentication or authorization.
- Do not execute destructive database commands.
- Do not modify or delete existing database records without approval.
- Do not treat hidden UI elements as a replacement for backend authorization.

## Development Workflow

- Inspect relevant existing files before implementing changes.
- Follow the approved task scope.
- Work in focused, manageable phases.
- Ask for approval before making changes outside the requested scope.
- Verify functionality after implementation.
- Never modify tests simply to make failing tests pass.
- Do not commit, push, merge, or switch Git branches without approval.

## Completion Report

After each implementation task, provide:

- A summary of the changes.
- A list of modified and created files.
- Verification and test results.
- Known issues or limitations.
- Any decisions that require approval.

Keep explanations concise and focused on important technical decisions.
---
name: git-commit-formatter
description: Formats git commit messages following the Conventional Commits specification. Use when the user asks to commit changes or write a commit message. Don't use for changelogs or release notes.
---

# git-commit-formatter

## Instrucciones
1. Ejecuta `git diff --staged` para ver los cambios.
2. Elige el tipo: feat, fix, docs, refactor, test o chore.
3. Escribe un resumen en imperativo de 72 caracteres como máximo.
4. Añade BREAKING CHANGE: en el pie si rompe compatibilidad.

## Restricciones
- No hagas git push sin pedir confirmación.
- No incluyas archivos fuera del staging.

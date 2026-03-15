# sistopweb

## Project Overview
Sistema web de gestión para ópticas. Permite manejar clientes, recetas oftalmológicas, productos (anteojos y lentes), obras sociales, profesionales y administración de la óptica.

## Goals
- Digitalizar la gestión de recetas y clientes de una óptica
- Soportar múltiples ópticas (multi-tenant via `optica_id`)
- Interface web simple para operadores de óptica

## Tech Stack
- Laravel 5.5 + PHP 7+
- MySQL (Eloquent ORM)
- Blade templates
- Laravel Mix (webpack)

## Key Entities
- **Óptica**: entidad raíz multi-tenant
- **Usuario/Cliente**: pacientes/clientes
- **Receta + RecetaLente**: prescripción oftalmológica
- **Producto/Anteojo**: catálogo de productos
- **Lentes**: LenteOftalmologo, LentePrueba
- **ObraSocial**: cobertura médica del cliente
- **Profesional**: oftalmólogos
- **Catálogos**: Color, Material, Tratamiento, TipoLente, etc.

## Repository
- Branch principal: `master`
- Working branch: `claude/integrate-gsd-features-3SMx8`

## Team
Solo developer project

## Initialized
2026-03-15

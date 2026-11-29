---
name: mensaje-de-commit
description: Escribe mensajes de commit en español. Úsala cuando el usuario pida hacer un commit, escribir un mensaje de commit o guardar los cambios en Git.
---

# Mensaje de commit

## Pasos

1. Revisa los cambios reales con `git status` y `git diff` (y `git diff --staged` si hay algo preparado).
2. Identifica qué se agregó, modificó o eliminó, y a qué área del proyecto corresponde. Básate en el diff, no inventes cambios.
3. Redacta el mensaje con el formato de abajo.
4. Muestra el mensaje al usuario y espera su aprobación antes de hacer el commit.

## Formato

- **Título:**
  - Empieza con el área entre corchetes, por ejemplo `[Carrito]`, `[Login]`, `[Footer]`.
  - Menos de 60 caracteres en total (corchetes incluidos).
  - En español y en imperativo ("Agrega", "Corrige", "Elimina"), sin punto final.
- Una línea en blanco.
- **Cuerpo:** explica el **porqué** del cambio (qué problema resuelve o qué lo motiva), no línea por línea.

## Ejemplo bueno

```
[Carrito] Corrige el cálculo del total

El descuento se aplicaba dos veces cuando el usuario tenía un cupón
y una oferta activa al mismo tiempo.
```

## Ejemplo malo

```
arreglos varios
```

No indica el área, ni qué cambió, ni por qué.

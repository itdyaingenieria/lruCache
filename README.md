# 🧠 LRU Cache en PHP (Arquitectura Hexagonal)

Este proyecto implementa un **sistema de caché LRU (Least Recently Used)** eficiente, desarrollado en PHP 8.2.18 con una **arquitectura hexagonal limpia y desacoplada**.

---

## 🚀 Características

- Operaciones `get()` y `put()` con **complejidad O(1)**
- Implementación con **lista doblemente enlazada**
- Arquitectura **Hexagonal (Domain, Application, Infrastructure)**
- **CLI interactivo** para pruebas manuales
- **Tests automáticos** con PHPUnit

---

## ⚙️ Instalación

```bash
composer install
composer dump-autoload
```

---

## 🧪 Ejecución de pruebas

```bash
composer test
```

---

## 💻 Uso básico

### Ejemplo automático

```bash
php app/main.php
```

### CLI interactivo

```bash
php app/cli.php
```

Comandos disponibles:

```
put <key> <value>
get <key>
dump
exit
```

---

## 🧩 Complejidad

| Operación | Complejidad temporal | Complejidad espacial |
| --------- | -------------------- | -------------------- |
| get()     | O(1)                 | O(n)                 |
| put()     | O(1)                 | O(n)                 |

---

## 🏗 Arquitectura Hexagonal

- **Domain** → Interfaces y entidades (LRUNode, LRUCacheInterface)
- **Infrastructure** → Implementación concreta (LRUCache)
- **Application** → Casos de uso (CacheService)
- **App** → Entradas del sistema (CLI y ejemplo)

---

## 📄 Licencia

MIT © 2025 Ing Diego Yama Andrade

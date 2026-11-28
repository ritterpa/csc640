---
title: "E00 Log in"
weight: 1
---

`POST /api/v1/auth/login`

Exchanges a username and password for a bearer token.

**Authentication:** Public (no token)

**Inputs:**

| Where | Name | Rules |
|---|---|---|
| Body | `username` | Required, up to 100 characters |
| Body | `password` | Required; checked against the stored bcrypt hash |

**Output:** `token` (JWT), `tokenType` ("Bearer"), `expiresIn` (seconds, 3600), `scope` ("read" or "read write").

**Status codes:** 200 · 400 (missing field or bad JSON) · 401 (wrong username or password)

## Success example

**Success:** the reader account logs in (the token is shortened here).

```bash
curl -s -X POST \
  -H 'Content-Type: application/json' \
  -d '{"username": "reader", "password": "ReaderPass123!"}' \
  http://localhost:8181/api/v1/auth/login
```

**Response: 200 OK**

```json
{
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciO…WT92GlbQ",
    "tokenType": "Bearer",
    "expiresIn": 3600,
    "scope": "read"
  }
}
```

## Failure example

**Failure:** a wrong password is rejected (an unknown username gets the same 401).

```bash
curl -s -X POST \
  -H 'Content-Type: application/json' \
  -d '{"username": "reader", "password": "WrongPass!"}' \
  http://localhost:8181/api/v1/auth/login
```

**Response: 401 Unauthorized**

```json
{
  "error": {
    "code": "UNAUTHORIZED",
    "message": "Invalid username or password."
  }
}
```

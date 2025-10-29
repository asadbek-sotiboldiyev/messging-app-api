# Messaging app backend API with PHP + Laravel

## Authentication: `/auth`
- `/auth/login` - Login to account

Params
  * email:    string | max_length = 150
  * password: string | min_length = 8

Response
```json
// 200 OK
{
    "ok": true,
    "token": "0|qwertyuiop123456798"
}
```

- `/auth/regsiter` - Create new account

  * name:     string | max_length = 150
  * email:    string | max_length = 150
  * password: string | min_length = 8


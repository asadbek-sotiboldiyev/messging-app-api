# Messaging app backend API with PHP + Laravel

## Authentication: `/auth`
- `/auth/login` - Login to account


- `/auth/regsiter` - Create new account
name: string | required | max_length = 150
email: string | required | type=email | max_length = 150
password: string | required | min_length = 8


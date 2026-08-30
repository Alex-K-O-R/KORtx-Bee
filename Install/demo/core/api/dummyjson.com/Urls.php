<?php
namespace app\api\DummyJson;

class Urls
{
    const GET_USERS_LIST = '/users';
    const LOGIN_USER = '/auth/login';
    const USER_TOKEN_REFRESH = '/auth/refresh';
}

//
///* providing accessToken in bearer */
//fetch('https://dummyjson.com/auth/me', {
//  method: 'GET',
//  headers: {
//    'Authorization': 'Bearer /* YOUR_ACCESS_TOKEN_HERE */', // Pass JWT via Authorization header
//  },
//  credentials: 'include' // Include cookies (e.g., accessToken) in the request
//})
//.then(res => res.json())
//.then(console.log);
//
//{
//    "id": 1,
//  "username": "emilys",
//  "email": "emily.johnson@x.dummyjson.com",
//  "firstName": "Emily",
//  "lastName": "Johnson",
//  "gender": "female",
//  "image": "https://dummyjson.com/icon/emilys/128"
//  ... // other user fields
//}
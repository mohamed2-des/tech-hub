#!/usr/bin/env python3
"""Rebuild api_collection/Mabiti.apidog.json to match routes/api.php."""
from __future__ import annotations

import copy
import json
import subprocess
import uuid
from pathlib import Path

ROOT = Path(__file__).parent
COLLECTION = ROOT / "Mabiti.apidog.json"

MODULE_ID = 3000001
ROOT_FOLDER_ID = 3001001
API_FOLDER_ID = 3001002
FOLDER_AUTH = 3001101
FOLDER_STATIC = 3001102
FOLDER_SHARED = 3001103
FOLDER_SETTINGS = 3001104
FOLDER_NOTIFICATIONS = 3001105
FOLDER_WALLET = 3001106
FOLDER_LOYALTY = 3001107
FOLDER_USER = 3001108
FOLDER_COUPONS = 3001109
FOLDER_MESSAGES = 3001110

STANDARD_HEADERS = [
    {
        "id": "hdr-ct",
        "name": "Content-Type",
        "required": True,
        "enable": True,
        "example": "application/json",
        "type": "string",
    },
    {
        "id": "hdr-acc",
        "name": "Accept",
        "required": True,
        "enable": True,
        "example": "application/json",
        "type": "string",
    },
    {
        "id": "hdr-lang",
        "name": "Accept-Language",
        "required": False,
        "enable": True,
        "example": "ar",
        "type": "string",
    },
]

ENVELOPE_SCHEMA = {
    "type": "object",
    "properties": {
        "status": {"type": "boolean"},
        "message": {"type": "string"},
        "data": {"type": "object"},
        "pagination": {"type": "object"},
    },
    "required": ["status", "message", "data", "pagination"],
    "x-apidog-orders": ["status", "message", "data", "pagination"],
}


def uid() -> str:
    return str(uuid.uuid4()).replace("-", "")[:24]


def api_id() -> str:
    return str(abs(hash(uuid.uuid4())) % 90_000_000 + 10_000_000)


def response_id() -> str:
    return str(abs(hash(uuid.uuid4())) % 900_000_000 + 100_000_000)


def ok_example(message: str, data) -> str:
    return json.dumps(
        {
            "status": True,
            "message": message,
            "data": data,
            "pagination": None,
        },
        indent=2,
        ensure_ascii=False,
    )


def err_example(message: str, *, data=None) -> str:
    """Matches responseError / bootstrap formatResponse envelopes."""
    return json.dumps(
        {
            "status": False,
            "message": message,
            "data": data if data is not None else {},
        },
        indent=2,
        ensure_ascii=False,
    )


ERROR_ENVELOPE_SCHEMA = {
    "type": "object",
    "properties": {
        "status": {"type": "boolean", "example": False},
        "message": {"type": "string"},
        "data": {"type": "object"},
    },
    "required": ["status", "message", "data"],
    "x-apidog-orders": ["status", "message", "data"],
}


def prop(typ: str = "string", *, description: str = "", example=None, enum: list | None = None) -> dict:
    item: dict = {"type": typ}
    if description:
        item["description"] = description
    if example is not None:
        item["example"] = example
    if enum is not None:
        item["enum"] = enum
    return item


def object_schema(properties: dict, required: list | None = None) -> dict:
    schema: dict = {
        "type": "object",
        "properties": properties,
        "x-apidog-orders": list(properties.keys()),
    }
    if required:
        schema["required"] = required
    return schema


def json_body(example: dict, properties: dict | None = None, required: list | None = None) -> dict:
    schema = object_schema(properties, required) if properties else {"type": "object"}
    return {
        "schema": schema,
        # Apidog Run/Body editor expects a JSON string. A raw object renders as "[object Object]".
        "example": json.dumps(example, ensure_ascii=False, indent=2),
    }


def qparam(name: str, *, example: str = "", description: str = "", required: bool = False, typ: str = "string") -> dict:
    return {
        "id": uid(),
        "name": name,
        "required": required,
        "enable": True,
        "example": example,
        "type": typ,
        "description": description,
    }


def make_api(
    name: str,
    method: str,
    path: str,
    *,
    description: str = "",
    json_body: dict | None = None,
    multipart: list | None = None,
    auth_bearer: bool = False,
    ordering: int = 0,
    response_example: str | None = None,
    error_example: str | None = None,
    validation_example: str | None = None,
    save_token: bool = False,
    path_params: list | None = None,
    query_params: list | None = None,
    no_content_type: bool = False,
):
    if not description:
        description = f"{method.upper()} {path}"

    headers = copy.deepcopy(STANDARD_HEADERS)
    for header in headers:
        header["id"] = uid()
    if no_content_type or method.lower() == "get":
        headers = [h for h in headers if h["name"] != "Content-Type"]
    if auth_bearer:
        headers.append(
            {
                "id": uid(),
                "name": "Authorization",
                "required": True,
                "enable": True,
                "example": "Bearer {{user_token}}",
                "type": "string",
            }
        )
    if multipart:
        for h in headers:
            if h["name"] == "Content-Type":
                h["example"] = "multipart/form-data"

    request_body = {
        "type": "none",
        "parameters": [],
        "required": False,
        "additionalContentTypes": [],
        "oasExtensions": "",
    }
    if json_body:
        request_body = {
            "type": "application/json",
            "parameters": [],
            "jsonSchema": json_body["schema"],
            "required": True,
            "mediaType": "",
            "examples": [
                {
                    "name": "Default",
                    "value": json_body["example"],
                    "mediaType": "application/json",
                    "description": "",
                }
            ],
            "oasExtensions": "",
        }
    elif multipart:
        request_body = {
            "type": "multipart/form-data",
            "parameters": multipart,
            "required": True,
            "mediaType": "",
            "examples": [],
            "oasExtensions": "",
        }

    post_processors = []
    if save_token:
        post_processors.append(
            {
                "executionTiming": "test",
                "defaultEnable": True,
                "enable": True,
                "data": (
                    "let res = pm.response.json();\n"
                    "if (res?.data?.token) {\n"
                    "    pm.environment.set('user_token', res.data.token);\n"
                    "}"
                ),
                "type": "customScript",
                "id": uid(),
            }
        )

    success_id = response_id()
    error_id = response_id()
    unauth_id = response_id()
    validation_id = response_id()

    has_request_body = bool(json_body or multipart)
    success_data = response_example or ok_example("OK", {})
    request_error_data = error_example or err_example("حدث خطأ ما، حاول مرة أخرى")
    validation_data = validation_example or err_example("بيانات غير صالحة")
    unauth_data = err_example("غير مصرح")

    responses = [
        {
            "id": success_id,
            "code": 200,
            "name": "Success",
            "headers": [],
            "jsonSchema": ENVELOPE_SCHEMA,
            "itemSchema": {},
            "description": "Successful response (responseSuccess).",
            "contentType": "json",
            "mediaType": "",
        },
        {
            "id": error_id,
            "code": 422,
            "name": "Request Error",
            "headers": [],
            "jsonSchema": ERROR_ENVELOPE_SCHEMA,
            "itemSchema": {},
            "description": "Business / request error (responseError).",
            "contentType": "json",
            "mediaType": "",
        },
    ]
    response_examples = [
        {
            "name": "Success",
            "data": success_data,
            "responseId": success_id,
            "description": "responseSuccess envelope: status=true, message, data, pagination.",
            "oasKey": "",
            "oasExtensions": "",
        },
        {
            "name": "Request Error",
            "data": request_error_data,
            "responseId": error_id,
            "description": "responseError envelope: status=false, message, data={}.",
            "oasKey": "",
            "oasExtensions": "",
        },
    ]

    if has_request_body:
        responses.append(
            {
                "id": validation_id,
                "code": 422,
                "name": "Validation Error",
                "headers": [],
                "jsonSchema": ERROR_ENVELOPE_SCHEMA,
                "itemSchema": {},
                "description": "Validation failed (Form Request / ValidationException).",
                "contentType": "json",
                "mediaType": "",
            }
        )
        response_examples.append(
            {
                "name": "Validation Error",
                "data": validation_data,
                "responseId": validation_id,
                "description": "Invalid or missing request fields.",
                "oasKey": "",
                "oasExtensions": "",
            }
        )

    if auth_bearer:
        responses.append(
            {
                "id": unauth_id,
                "code": 401,
                "name": "Unauthorized",
                "headers": [],
                "jsonSchema": ERROR_ENVELOPE_SCHEMA,
                "itemSchema": {},
                "description": "Missing or invalid Bearer token.",
                "contentType": "json",
                "mediaType": "",
            }
        )
        response_examples.append(
            {
                "name": "Unauthorized",
                "data": unauth_data,
                "responseId": unauth_id,
                "description": "Auth required — send Authorization: Bearer {{user_token}}.",
                "oasKey": "",
                "oasExtensions": "",
            }
        )

    return {
        "name": name,
        "api": {
            "id": api_id(),
            "method": method,
            "path": path,
            "parameters": {
                "query": query_params or [],
                "path": path_params or [],
                "cookie": [],
                "header": headers,
            },
            "auth": (
                {"type": "bearer", "bearer": {"token": "{{user_token}}"}}
                if auth_bearer
                else {}
            ),
            "securityScheme": {},
            "commonParameters": {"query": [], "body": [], "cookie": [], "header": []},
            "responses": responses,
            "responseExamples": response_examples,
            "requestBody": request_body,
            "description": description,
            "tags": [],
            "status": "released",
            "serverId": "",
            "operationId": "",
            "sourceUrl": "",
            "ordering": ordering,
            "cases": [],
            "mocks": [],
            "customApiFields": "{}",
            "advancedSettings": {"disabledSystemHeaders": []},
            "mockScript": [],
            "codeSamples": [],
            "commonResponseStatus": {},
            "responseChildren": [],
            "visibility": "INHERITED",
            "moduleId": MODULE_ID,
            "oasExtensions": "",
            "type": "http",
            "preProcessors": [],
            "postProcessors": post_processors,
            "inheritPostProcessors": {},
            "inheritPreProcessors": {},
        },
    }



def folder(
    name: str,
    folder_id: int,
    items: list,
    *,
    description: str = "",
    ordering: int = 0,
    parent_id: int | None = None,
):
    resolved_parent = API_FOLDER_ID if parent_id is None else parent_id
    for item in items:
        if isinstance(item, dict) and "api" not in item and "items" in item:
            item["parentId"] = folder_id
    return {
        "name": name,
        "id": folder_id,
        "auth": [],
        "securityScheme": {},
        "parentId": resolved_parent,
        "serverId": "",
        "description": description,
        "identityPattern": {
            "httpApi": {"type": "inherit", "bodyType": "", "fields": []}
        },
        "shareSettings": [],
        "visibility": "INHERITED",
        "moduleId": MODULE_ID,
        "preProcessors": [
            {"id": "inheritProcessors", "type": "inheritProcessors", "data": {}}
        ],
        "postProcessors": [
            {"id": "inheritProcessors", "type": "inheritProcessors", "data": {}}
        ],
        "inheritPostProcessors": {},
        "inheritPreProcessors": {},
        "ordering": ordering,
        "items": items,
    }


def path_param(name: str, example: str = "1"):
    return {
        "id": uid(),
        "name": name,
        "required": True,
        "enable": True,
        "example": example,
        "type": "integer",
    }


def mp(name: str, *, required: bool = True, typ: str = "string", example: str = "", description: str = ""):
    return {
        "id": uid(),
        "name": name,
        "required": required,
        "enable": True,
        "type": typ,
        "example": example,
        "description": description,
    }



def labeled(id_value, name: str, *, bg_color: str | None = None, f_color: str | None = None) -> dict:
    item = {"id": id_value, "name": name}
    if bg_color is not None:
        item["bg_color"] = bg_color
    if f_color is not None:
        item["f_color"] = f_color
    return item


PROFILE_USER = {
    "id": 1,
    "name": "محمد العتيبي",
    "city": {"id": 1, "name": "الرياض"},
    "email": "user@example.com",
    "phone": "501234567",
    "image": "http://base.test/default/profile.jpg",
    "is_notify": 1,
    "lang": 1,
}

LOGIN_DATA = {
    "user": PROFILE_USER,
    "type": 1,
    "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
}


def build_items() -> list:
    empty_body = {
        "schema": {
            "type": "object",
            "description": "No fields. Send an empty JSON object {}.",
            "properties": {},
            "x-apidog-orders": [],
        },
        "example": "{}",
    }
    phone_body = json_body(
        {"phone": "0501234567"},
        {
            "phone": prop(
                description="Saudi mobile. Accepts 05XXXXXXXX, 5XXXXXXXX, or 9665XXXXXXXX. Digits only.",
                example="0501234567",
            )
        },
        ["phone"],
    )

    return [
        folder(
            "Auth",
            FOLDER_AUTH,
            [
                make_api(
                    "Check phone",
                    "post",
                    "/auth/check-phone",
                    json_body=phone_body,
                    description=(
                        "Check whether a Saudi mobile already exists.\n"
                        "Body: phone (required). Formats 05 / 5 / 9665.\n"
                        "Returns exists=true|false. No auth.\n"
                        "Does not send OTP by itself — use login after the user exists."
                    ),
                    response_example=ok_example(
                        "تم التحقق من رقم الجوال بنجاح",
                        {"exists": True},
                    ),
                    validation_example=err_example("رقم الجوال مطلوب"),
                ),
                make_api(
                    "Login",
                    "post",
                    "/auth/login",
                    json_body=json_body(
                        {"phone": "0501234567", "otp": 1234, "fcm_token": "token"},
                        {
                            "phone": prop(description="Saudi mobile that exists in users.phone.", example="0501234567"),
                            "otp": prop("integer", description="OTP code. Required.", example=1234),
                            "fcm_token": prop(description="Optional FCM device token.", example="token"),
                        },
                        ["phone", "otp"],
                    ),
                    save_token=True,
                    description=(
                        "Login with Saudi phone + OTP.\n"
                        "Body: phone (required, must exist), otp (required integer), fcm_token (optional).\n"
                        "Saves token to {{user_token}}. No auth."
                    ),
                    response_example=ok_example("تم تسجيل الدخول بنجاح", LOGIN_DATA),
                    validation_example=err_example("رمز التحقق مطلوب"),
                ),
                make_api(
                    "Register (client)",
                    "post",
                    "/auth/register",
                    json_body=json_body(
                        {
                            "name": "محمد العتيبي",
                            "phone": "0501234567",
                            "email": "user@example.com",
                            "city_id": 1,
                            "lat": "24.7136",
                            "long": "46.6753",
                            "location": "الرياض",
                            "fcm_token": "token",
                        },
                        {
                            "name": prop(description="Required. Max 255.", example="محمد العتيبي"),
                            "phone": prop(description="Required unique Saudi mobile. Max 20.", example="0501234567"),
                            "email": prop(description="Optional unique email.", example="user@example.com"),
                            "city_id": prop("integer", description="Required. Exists in cities.", example=1),
                            "lat": prop(description="Optional latitude string.", example="24.7136"),
                            "long": prop(description="Optional longitude string.", example="46.6753"),
                            "location": prop(description="Optional address text. Max 500.", example="الرياض"),
                            "fcm_token": prop(description="Optional FCM token.", example="token"),
                        },
                        ["name", "phone", "city_id"],
                    ),
                    save_token=True,
                    description=(
                        "Register a client user. No auth.\n"
                        "Body: name, phone, city_id (required); email, lat, long, location, fcm_token (optional)."
                    ),
                    response_example=ok_example("تم التسجيل بنجاح", LOGIN_DATA),
                ),
                make_api(
                    "Technical register",
                    "post",
                    "/auth/technical-register",
                    multipart=[
                        mp("name", example="محمد العتيبي", description="Required. Max 255."),
                        mp("phone", example="0501234567", description="Required unique Saudi mobile."),
                        mp("email", required=False, example="tech@example.com", description="Optional unique email."),
                        mp("city_id", example="1", description="Required. Exists in cities."),
                        mp("lat", required=False, example="24.7136"),
                        mp("long", required=False, example="46.6753"),
                        mp("location", required=False, example="الرياض"),
                        mp("category_id", example="1", description="Required. Exists in categories."),
                        mp("experience", required=False, example="5", description="Optional years. Integer >= 0."),
                        mp("bio", required=False, example="فني صيانة", description="Optional. Max 1000."),
                        mp("sub_categories[0]", required=False, example="1", description="Optional subcategory ids."),
                        mp("image", required=False, typ="file", description="Profile image."),
                        mp("Work_permit_photo", required=False, typ="file", description="Work permit photo."),
                        mp("identity_photo", required=False, typ="file", description="Identity photo."),
                        mp("works_photos[0]", required=False, typ="file", description="Portfolio work photos."),
                        mp("saturday[from]", required=False, example="09:00", description="Day schedule H:i when day is sent."),
                        mp("saturday[to]", required=False, example="17:00"),
                        mp("saturday[is_active]", required=False, example="1", description="0 or 1."),
                    ],
                    description=(
                        "Register a technician/provider. No auth. Awaits admin approval.\n"
                        "Body (multipart): name, phone, city_id, category_id (required); "
                        "email, location, experience, bio, sub_categories, images, weekday schedules (optional).\n"
                        "Weekday keys: saturday..friday with from/to (H:i) and is_active (0|1)."
                    ),
                    response_example=ok_example("تم التسجيل بنجاح، بانتظار الموافقة", {}),
                ),
                make_api(
                    "Company register",
                    "post",
                    "/auth/company-register",
                    multipart=[
                        mp("name", example="شركة المثال", description="Required. Max 255."),
                        mp("email", example="company@example.com", description="Required unique email."),
                        mp("license_number", example="CR-123456", description="Required unique commercial license."),
                        mp("phone", required=False, example="0501234567", description="Optional unique phone."),
                        mp("profile", required=False, typ="file", description="Company profile image."),
                        mp("license_image", required=False, typ="file", description="License image."),
                    ],
                    description=(
                        "Register a company account. No auth.\n"
                        "Body (multipart): name, email, license_number (required); phone, profile, license_image (optional)."
                    ),
                    response_example=ok_example("تم التسجيل بنجاح", {}),
                ),
                make_api(
                    "Profile",
                    "get",
                    "/auth/profile",
                    auth_bearer=True,
                    description="Get the authenticated user profile. No body. Auth required.",
                    response_example=ok_example("تم جلب الملف الشخصي بنجاح", LOGIN_DATA),
                ),
                make_api(
                    "Update profile",
                    "post",
                    "/auth/update-profile",
                    auth_bearer=True,
                    multipart=[
                        mp("name", required=False, example="محمد العتيبي", description="Sometimes required when sent."),
                        mp("phone", required=False, example="0507654321", description="Unique phone when sent."),
                        mp("email", required=False, example="user@example.com", description="Unique email when sent."),
                        mp("city_id", required=False, example="1", description="Exists in cities when sent."),
                        mp("image", required=False, typ="file", description="Profile image."),
                        mp("works_photos[0]", required=False, typ="file", description="Technical users only."),
                    ],
                    description=(
                        "Update profile fields. Auth required.\n"
                        "Body (multipart): name, phone, email, city_id, image (optional each); "
                        "works_photos only for technical users (type 3)."
                    ),
                    response_example=ok_example("تم تحديث الملف الشخصي بنجاح", LOGIN_DATA),
                ),
                make_api(
                    "Update company profile",
                    "post",
                    "/auth/update-company-profile",
                    auth_bearer=True,
                    multipart=[
                        mp("name", required=False, example="شركة المثال"),
                        mp("email", required=False, example="company@example.com"),
                        mp("license_number", required=False, example="CR-123456"),
                        mp("phone", required=False, example="0501234567"),
                        mp("profile", required=False, typ="file"),
                        mp("license_image", required=False, typ="file"),
                    ],
                    description=(
                        "Update company profile. Auth required.\n"
                        "Body (multipart): same fields as company register (all optional when updating)."
                    ),
                    response_example=ok_example("تم تحديث الملف الشخصي بنجاح", LOGIN_DATA),
                ),
                make_api(
                    "Update location",
                    "post",
                    "/auth/update-location",
                    auth_bearer=True,
                    json_body=json_body(
                        {"lat": 24.7136, "long": 46.6753, "location": "الرياض"},
                        {
                            "lat": prop("number", description="Required latitude.", example=24.7136),
                            "long": prop("number", description="Required longitude.", example=46.6753),
                            "location": prop(description="Required address text.", example="الرياض"),
                        },
                        ["lat", "long", "location"],
                    ),
                    description="Update user lat/long/location. Auth required.",
                    response_example=ok_example("تم تحديث الموقع بنجاح", None),
                ),
                make_api(
                    "Logout",
                    "post",
                    "/auth/logout",
                    auth_bearer=True,
                    json_body=empty_body,
                    description="Revoke the current Sanctum token. Auth required. Body: empty JSON {}.",
                    response_example=ok_example("تم تسجيل الخروج بنجاح", {}),
                ),
                make_api(
                    "Delete account",
                    "post",
                    "/auth/delete-account",
                    auth_bearer=True,
                    json_body=empty_body,
                    description="Soft-delete the authenticated account. Auth required. Body: empty JSON {}.",
                    response_example=ok_example("تم حذف الحساب بنجاح", {}),
                ),
                make_api(
                    "Check delete account",
                    "get",
                    "/auth/check-delete-account",
                    auth_bearer=True,
                    description=(
                        "Check whether the account can be deleted. Auth required.\n"
                        "Returns can_delete boolean."
                    ),
                    response_example=ok_example(
                        "تم التحقق من إمكانية حذف الحساب بنجاح.",
                        {"can_delete": True},
                    ),
                ),
            ],
            description="Authentication, registration, profile, and location. Saudi mobile 05 or 966.",
        ),
        folder(
            "Static",
            FOLDER_STATIC,
            [
                make_api(
                    "Privacy",
                    "get",
                    "/static/privacy",
                    description="Public privacy policy for Accept-Language. No body. No auth.",
                    response_example=ok_example("تم الاسترجاع بنجاح.", {"content": "<p>سياسة الخصوصية</p>"}),
                ),
                make_api(
                    "Terms",
                    "get",
                    "/static/terms",
                    description="Public terms and conditions. No body. No auth.",
                    response_example=ok_example("تم الاسترجاع بنجاح.", {"content": "<p>الشروط والأحكام</p>"}),
                ),
                make_api(
                    "About us",
                    "get",
                    "/static/about-us",
                    description="Public about-us content. No body. No auth.",
                    response_example=ok_example("تم الاسترجاع بنجاح.", {"content": "<p>عن مبيتي</p>"}),
                ),
                make_api(
                    "FAQs",
                    "get",
                    "/static/faqs",
                    description="Active FAQs for the current locale. No body. No auth.",
                    response_example=ok_example(
                        "تم الاسترجاع بنجاح.",
                        [{"id": 1, "question": "كيف أسجل؟", "answer": "أدخل رقم الجوال.", "order": 1}],
                    ),
                ),
                make_api(
                    "Contact us",
                    "post",
                    "/static/contact-us",
                    json_body=json_body(
                        {
                            "name": "محمد",
                            "email": "user@example.com",
                            "phone": "0501234567",
                            "subject": "استفسار",
                            "message": "مرحبا",
                        },
                        {
                            "name": prop(description="Required. Max 255.", example="محمد"),
                            "email": prop(description="Optional valid email. Max 255.", example="user@example.com"),
                            "phone": prop(description="Optional phone. Max 20.", example="0501234567"),
                            "subject": prop(description="Optional subject. Max 255.", example="استفسار"),
                            "message": prop(description="Required message. Max 2000.", example="مرحبا"),
                        },
                        ["name", "message"],
                    ),
                    description=(
                        "Submit a contact message. No auth.\n"
                        "Body: name, message (required); email, phone, subject (optional)."
                    ),
                    response_example=ok_example("تم الإرسال بنجاح.", {}),
                ),
            ],
            description="Public legal/content pages and contact form. No auth.",
        ),
        folder(
            "Shared",
            FOLDER_SHARED,
            [
                make_api(
                    "Categories",
                    "get",
                    "/shared/categories",
                    description="Public service categories. No body. No auth.",
                    response_example=ok_example(
                        "تم الاسترجاع بنجاح.",
                        [{"id": 1, "name": "صيانة", "image": "http://base.test/default/category.png"}],
                    ),
                ),
                make_api(
                    "Sub categories",
                    "get",
                    "/shared/{id}/sub-categories",
                    path_params=[path_param("id", "1")],
                    description="Sub-categories for a category id. Path: id. No auth.",
                    response_example=ok_example(
                        "تم الاسترجاع بنجاح.",
                        [{"id": 1, "name": "كهرباء", "category_id": 1}],
                    ),
                ),
                make_api(
                    "Cities",
                    "get",
                    "/shared/cities",
                    description="Public cities list {id, name}. No body. No auth.",
                    response_example=ok_example(
                        "تم الاسترجاع بنجاح.",
                        [{"id": 1, "name": "الرياض"}, {"id": 2, "name": "جدة"}],
                    ),
                ),
                make_api(
                    "Cancel reasons",
                    "get",
                    "/shared/cancel-reasons",
                    description="Public cancel reasons {id, name} for current locale. No body. No auth.",
                    response_example=ok_example(
                        "تم الاسترجاع بنجاح.",
                        [{"id": 1, "name": "تغيير الخطط"}],
                    ),
                ),
                make_api(
                    "Payment methods",
                    "get",
                    "/shared/payment-methods",
                    description="Public payment methods {id, name, image}. No body. No auth.",
                    response_example=ok_example(
                        "تم الاسترجاع بنجاح.",
                        [
                            {"id": 1, "name": "فيزا", "image": "http://base.test/default/payment/visa.png"},
                            {"id": 2, "name": "آبل باي", "image": "http://base.test/default/payment/apple.png"},
                            {"id": 3, "name": "محفظة", "image": "http://base.test/default/payment/wallet.png"},
                        ],
                    ),
                ),
            ],
            description="Public lookups: categories, cities, cancel reasons, payment methods. No auth.",
        ),
        folder(
            "Settings",
            FOLDER_SETTINGS,
            [
                make_api(
                    "Change notification status",
                    "post",
                    "/settings/change-notification-status",
                    auth_bearer=True,
                    json_body=empty_body,
                    description="Toggle push notifications (is_notify). Auth required. Body: empty JSON {}.",
                    response_example=ok_example("تم التحديث بنجاح.", {}),
                ),
                make_api(
                    "Update language",
                    "post",
                    "/settings/update-language",
                    auth_bearer=True,
                    json_body=json_body(
                        {"language": "1"},
                        {
                            "language": prop(
                                description="Required. 1 = Arabic, 2 = English.",
                                example="1",
                                enum=["1", "2"],
                            )
                        },
                        ["language"],
                    ),
                    description="Update app language. Auth required. Body: language (1=ar, 2=en).",
                    response_example=ok_example("تم التحديث بنجاح.", {}),
                ),
            ],
            description="User settings: notifications toggle and language. Auth required.",
        ),
        folder(
            "Notifications",
            FOLDER_NOTIFICATIONS,
            [
                make_api(
                    "List notifications",
                    "get",
                    "/notifications",
                    auth_bearer=True,
                    description="List notifications for the authenticated user. No body. Auth required.",
                    response_example=ok_example(
                        "تم الاسترجاع بنجاح.",
                        [
                            {
                                "id": "uuid",
                                "title": "إشعار",
                                "body": "نص الإشعار",
                                "type": "system",
                                "read_at": None,
                                "is_read": False,
                                "created_at": "منذ ساعتين",
                            }
                        ],
                    ),
                ),
                make_api(
                    "Mark as read",
                    "post",
                    "/notifications/mark-as-read",
                    auth_bearer=True,
                    json_body=empty_body,
                    description="Mark all notifications as read. Auth required. Body: empty JSON {}.",
                    response_example=ok_example("تم التحديث بنجاح.", {}),
                ),
            ],
            description="User notifications list and mark-as-read. Auth required.",
        ),
        folder(
            "Wallet",
            FOLDER_WALLET,
            [
                make_api(
                    "History",
                    "get",
                    "/wallet/history",
                    auth_bearer=True,
                    query_params=[
                        qparam(
                            "filter",
                            example="0",
                            typ="integer",
                            description="Optional transaction filter. Default 0.",
                        )
                    ],
                    description="Wallet balance and transactions. Auth required. Query: filter (optional).",
                    response_example=ok_example(
                        "تم الاسترجاع بنجاح.",
                        {
                            "balance": 150.0,
                            "transactions": [
                                {
                                    "id": 1,
                                    "type": "deposit",
                                    "amount": 50.0,
                                    "created_at": "02:00 م - 18/08/2026",
                                    "description": "شحن رصيد",
                                }
                            ],
                        },
                    ),
                ),
                make_api(
                    "Deposit",
                    "post",
                    "/wallet/deposit",
                    auth_bearer=True,
                    json_body=json_body(
                        {"amount": 100},
                        {"amount": prop("number", description="Deposit amount in SAR.", example=100)},
                        ["amount"],
                    ),
                    description="Charge the wallet. Auth required. Body: amount (required number).",
                    response_example=ok_example("تم شحن الرصيد بنجاح.", {"new_balance": 250.0}),
                ),
            ],
            description="Wallet balance, history, and deposit. Auth required.",
        ),
        folder(
            "Loyalty Points",
            FOLDER_LOYALTY,
            [
                make_api(
                    "Loyalty points",
                    "get",
                    "/loyalty-points",
                    auth_bearer=True,
                    description=(
                        "Current loyalty points balance and history. Auth required.\n"
                        "No body. Returns balance + history rows (points, source_number, source_type, created_at)."
                    ),
                    response_example=ok_example(
                        "تم الاسترجاع بنجاح.",
                        {
                            "balance": 120,
                            "history": [
                                {
                                    "points": 10,
                                    "source_number": "#1001",
                                    "source_type": "Order",
                                    "created_at": "2026 Aug 18",
                                }
                            ],
                        },
                    ),
                ),
            ],
            description="Loyalty points balance and history. Auth required.",
        ),
        folder(
            "User",
            FOLDER_USER,
            [
                make_api(
                    "Rate user",
                    "post",
                    "/user/rate-user",
                    auth_bearer=True,
                    json_body=json_body(
                        {
                            "rated_user_id": 2,
                            "type": 1,
                            "rateable_id": 10,
                            "rating": 5,
                            "comment": "ممتاز",
                        },
                        {
                            "rated_user_id": prop("integer", description="Required. Exists in users.", example=2),
                            "type": prop(
                                "integer",
                                description="Required. 1=order, 2=reservation/service.",
                                example=1,
                                enum=[1, 2],
                            ),
                            "rateable_id": prop(
                                "integer",
                                description="Required. Order id when type=1, reservation id when type=2.",
                                example=10,
                            ),
                            "rating": prop("integer", description="Required. 1–5.", example=5),
                            "comment": prop(description="Optional. Max 1000.", example="ممتاز"),
                        },
                        ["rated_user_id", "type", "rateable_id", "rating"],
                    ),
                    description=(
                        "Rate another user for an order or reservation. Auth required.\n"
                        "Body: rated_user_id, type (1|2), rateable_id, rating (1–5); comment optional."
                    ),
                    response_example=ok_example("تم التقييم بنجاح.", {}),
                ),
                make_api(
                    "My ratings",
                    "get",
                    "/user/ratings",
                    auth_bearer=True,
                    description="List ratings received by the authenticated user. No body. Auth required.",
                    response_example=ok_example(
                        "تم الاسترجاع بنجاح.",
                        [
                            {
                                "id": 1,
                                "user_id": 5,
                                "user": PROFILE_USER,
                                "rating": 5,
                                "comment": "ممتاز",
                                "created_at": "منذ يوم",
                            }
                        ],
                    ),
                ),
                folder(
                    "Coupons",
                    FOLDER_COUPONS,
                    [
                        make_api(
                            "Apply coupon",
                            "post",
                            "/user/coupons/apply",
                            auth_bearer=True,
                            json_body=json_body(
                                {"code": "SAVE10", "order_id": 1},
                                {
                                    "code": prop(description="Required coupon code.", example="SAVE10"),
                                    "order_id": prop("integer", description="Required. Exists in orders.", example=1),
                                },
                                ["code", "order_id"],
                            ),
                            description="Apply a coupon to an order. Auth required.",
                            response_example=ok_example("تم تطبيق الكوبون بنجاح.", {}),
                        ),
                        make_api(
                            "Remove coupon",
                            "post",
                            "/user/coupons/remove",
                            auth_bearer=True,
                            json_body=json_body(
                                {"code": "SAVE10", "order_id": 1},
                                {
                                    "code": prop(description="Required coupon code.", example="SAVE10"),
                                    "order_id": prop("integer", description="Required. Exists in orders.", example=1),
                                },
                                ["code", "order_id"],
                            ),
                            description="Remove an applied coupon from an order. Auth required.",
                            response_example=ok_example("تم إزالة الكوبون بنجاح.", {}),
                        ),
                    ],
                    description="Apply/remove coupons on orders. Auth required.",
                    parent_id=FOLDER_USER,
                ),
            ],
            description="Ratings and coupons for the authenticated user.",
        ),
        folder(
            "Messages",
            FOLDER_MESSAGES,
            [
                make_api(
                    "Get chat messages",
                    "get",
                    "/messages/chat/{chat_id}",
                    auth_bearer=True,
                    path_params=[path_param("chat_id", "1")],
                    description="Paginated messages for a chat. Auth required. Path: chat_id.",
                    response_example=ok_example(
                        "تم جلب الرسائل بنجاح",
                        [
                            {
                                "id": 1,
                                "message": "مرحبا",
                                "sender_id": 1,
                                "created_at": "2026-08-18 14:00:00",
                                "image": "",
                                "is_provider": 0,
                            }
                        ],
                    ),
                ),
                make_api(
                    "Send message",
                    "post",
                    "/messages/send",
                    auth_bearer=True,
                    multipart=[
                        mp("chat_id", example="1", description="Required. Exists in chats."),
                        mp("message", required=False, example="مرحبا", description="Required unless file is sent. Max 1000."),
                        mp("file", required=False, typ="file", description="Optional chat attachment."),
                    ],
                    description=(
                        "Send a chat message. Auth required.\n"
                        "Body (multipart): chat_id (required); message required unless file is attached."
                    ),
                    response_example=ok_example(
                        "تم إرسال الرسالة بنجاح",
                        {
                            "id": 1,
                            "message": "مرحبا",
                            "sender_id": 1,
                            "created_at": "2026-08-18 14:00:00",
                            "image": "",
                            "is_provider": 0,
                        },
                    ),
                ),
            ],
            description="Chat messages. Auth required.",
        ),
    ]


def _walk_items_for_apis(nodes: list[dict], out: list[tuple[str, str]]) -> None:
    for node in nodes:
        if not isinstance(node, dict):
            continue

        api = node.get("api")
        if isinstance(api, dict):
            method = str(api.get("method", "")).upper()
            path = str(api.get("path", "")).lstrip("/")
            if method and path:
                if not path.startswith("api/v1/"):
                    path = f"api/v1/{path}"
                out.append((method, path))

        children = node.get("items")
        if isinstance(children, list):
            _walk_items_for_apis(children, out)


def _collect_generated_api_endpoints(items: list[dict]) -> set[tuple[str, str]]:
    endpoints: list[tuple[str, str]] = []
    _walk_items_for_apis(items, endpoints)
    return set(endpoints)


def _collect_route_api_endpoints() -> set[tuple[str, str]]:
    project_root = ROOT.parent
    result = subprocess.run(
        ["php", "artisan", "route:list", "--json"],
        cwd=project_root,
        capture_output=True,
        text=True,
        check=False,
    )

    if result.returncode != 0:
        raise RuntimeError(result.stderr or result.stdout or "route:list failed")

    routes = json.loads(result.stdout)
    endpoints: set[tuple[str, str]] = set()

    for route in routes:
        uri = route.get("uri")
        if not isinstance(uri, str) or not uri.startswith("api/v1/"):
            continue

        route_name = route.get("name") or ""
        if "generated::" in route_name:
            continue

        methods = str(route.get("method", "")).split("|")
        for method in methods:
            normalized = method.strip().upper()
            if normalized and normalized != "HEAD":
                endpoints.add((normalized, uri))

    return endpoints


def ensure_route_coverage(items: list[dict]) -> None:
    generated = _collect_generated_api_endpoints(items)
    routes = _collect_route_api_endpoints()

    missing = sorted(routes - generated)
    extra = sorted(generated - routes)

    if not missing and not extra:
        return

    lines = ["Apidog builder is out of sync with routes/api.php"]
    if missing:
        lines.append(f"Missing endpoints ({len(missing)}):")
        lines.extend([f"  - {m} {u}" for m, u in missing])
    if extra:
        lines.append(f"Extra endpoints ({len(extra)}):")
        lines.extend([f"  - {m} {u}" for m, u in extra])

    raise SystemExit("\n".join(lines))


def build_collection(items: list) -> dict:
    api_folder = folder(
        "API",
        API_FOLDER_ID,
        items,
        description="All Mabiti mobile API endpoints from routes/api.php",
        parent_id=ROOT_FOLDER_ID,
    )
    api_folder["parentId"] = ROOT_FOLDER_ID

    return {
        "apidogProject": "1.0.0",
        "$schema": {
            "app": "apidog",
            "type": "project",
            "version": "1.2.0",
        },
        "info": {
            "name": "Mabiti",
            "description": "Mabiti (مبيتي) — Mobile API. Base URL: {{BASE_URL}}/api/v1",
            "mockRule": {
                "rules": [],
                "enableSystemRule": True,
            },
        },
        "projectSetting": {
            "id": str(MODULE_ID),
            "auth": {},
            "securityScheme": {},
            "gateway": [],
            "language": "en-US",
            "apiStatuses": ["developing", "testing", "released", "deprecated"],
            "mockSettings": {},
            "preProcessors": [],
            "postProcessors": [],
            "advancedSettings": {
                "allowAutomationWriteAutomationCreatedSprintBranch": True,
                "enableJsonc": False,
                "enableBigint": False,
                "responseValidate": True,
                "enableTestScenarioSetting": False,
                "enableYAPICompatScript": False,
                "isDefaultUrlEncoding": 3,
            },
            "servers": [
                {
                    "id": "default",
                    "name": "Default Server",
                    "importSourceServerId": "default",
                    "moduleId": MODULE_ID,
                }
            ],
            "cloudMock": {
                "enable": False,
                "security": "free",
                "tokenKey": "apidogToken",
                "isCreatedAutomaticallyByDefaultConfigFromAdmin": True,
            },
        },
        "apiCollection": [
            {
                "name": "Root",
                "id": ROOT_FOLDER_ID,
                "auth": [],
                "securityScheme": {},
                "parentId": 0,
                "serverId": "",
                "description": "",
                "identityPattern": {
                    "httpApi": {
                        "type": "methodAndPath",
                        "bodyType": "",
                        "fields": [],
                    }
                },
                "shareSettings": {},
                "visibility": "SHARED",
                "moduleId": MODULE_ID,
                "preProcessors": [],
                "postProcessors": [],
                "inheritPostProcessors": {},
                "inheritPreProcessors": {},
                "items": [api_folder],
            }
        ],
        "socketCollection": [],
        "docCollection": [],
        "webSocketCollection": [],
        "socketIOCollection": [],
        "mcpClientCollection": [],
        "responseCollection": [
            {
                "id": MODULE_ID + 10,
                "name": "Root",
                "type": "root",
                "children": [],
                "moduleId": MODULE_ID,
                "parentId": 0,
                "ordering": [],
                "items": [],
            }
        ],
        "schemaCollection": [
            {
                "id": MODULE_ID + 11,
                "name": "Root",
                "visibility": "SHARED",
                "moduleId": MODULE_ID,
                "items": [],
                "ordering": [],
            }
        ],
        "securitySchemeCollection": [
            {
                "id": MODULE_ID + 12,
                "moduleId": MODULE_ID,
                "name": "Root",
                "items": [],
                "ordering": [],
            }
        ],
        "oasComponentCollection": [],
        "requestCollection": [
            {
                "name": "Root",
                "children": [],
                "ordering": [],
                "items": [],
            }
        ],
        "apiTestCaseCollection": [
            {
                "id": 0,
                "name": "Root",
                "children": [],
                "items": [],
            }
        ],
        "testCaseReferences": [],
        "environments": [],
        "commonScripts": [],
        "databaseConnections": [],
        "globalVariables": [
            {
                "id": str(MODULE_ID),
                "variables": [],
            }
        ],
        "commonParameters": None,
        "customFunctions": [],
        "projectTestCaseCategories": [
            {"id": MODULE_ID + 21, "name": "Positive", "description": "Valid inputs and correct expected results."},
            {"id": MODULE_ID + 22, "name": "Negative", "description": "Invalid inputs such as missing fields or wrong types."},
            {"id": MODULE_ID + 23, "name": "Boundary", "description": "Extreme or edge conditions."},
            {"id": MODULE_ID + 24, "name": "Security", "description": "Cases that may expose API security risks."},
            {"id": MODULE_ID + 25, "name": "Other", "description": "Unclassified test cases."},
        ],
        "projectTestCaseTags": [],
        "projectAssociations": [],
        "moduleSettings": [
            {
                "id": str(MODULE_ID),
                "name": "Mabiti",
                "description": "",
                "moduleVariables": [
                    {
                        "name": "BASE_URL",
                        "initialValue": "http://base.test",
                        "value": "http://base.test",
                        "description": "",
                        "isBindInitial": True,
                        "isSync": True,
                    },
                    {
                        "name": "user_token",
                        "initialValue": "",
                        "value": "",
                        "description": "Sanctum token for authenticated requests",
                        "isBindInitial": True,
                        "isSync": True,
                    },
                ],
                "openApiInfo": {},
            }
        ],
    }


def main():
    items = build_items()
    for item in items:
        if isinstance(item, dict):
            item["parentId"] = API_FOLDER_ID
    ensure_route_coverage(items)
    data = build_collection(items)
    COLLECTION.write_text(
        json.dumps(data, indent=2, ensure_ascii=False) + "\n",
        encoding="utf-8",
    )
    print(f"Updated {COLLECTION}")


if __name__ == "__main__":
    main()

# eSIM Access API Integration Documentation

## Overview
eSIM Access provides a global eSIM solution with support for over 140+ countries. The API is robust, offering lifecycle management, usage tracking, and top-ups.

**Base URL:** `https://api.esimaccess.com`

---

## Authentication
EsimAccess uses custom headers for authentication. Each request must include:

| Header | Description |
| --- | --- |
| `RT-AccessCode` | Your Merchant Access Code |
| `RT-Timestamp` | Current timestamp (ISO 8601 or Unix) |
| `RT-RequestID` | Unique UUID for the request |
| `RT-Signature` | HMAC-SHA256 signature of the payload |

---

## Service Domains
The SDK implements the following features for EsimAccess:

### 1. Catalog & Discovery
*   **Get All Data Packages**: `POST /api/v1/open/package/list`
    *   Filters: `locationCode`, `type` (BASE/TOPUP), `packageCode`, `slug`, `iccid`.
    *   Key data: `price` (*10000), `volume`, `duration`, `smsStatus`, `speed`, `ipExport`.
*   **List Supported Regions**: `POST /api/v1/open/location/list`
    *   Returns country and group (e.g., EU-42, AS-31) names and codes.

### 2. Ordering & Lifecycle
*   **Order Profiles (New eSIM)**: `POST /api/v1/open/esim/order`
    *   Supports batch ordering of multiple package codes.
    *   Requires `transactionId`.
*   **Top Up Existing eSIM**: `POST /api/v1/open/esim/topup`
    *   Allocates a new package to an existing `iccid` or `esimTranNo`.
*   **Cancel Profile (Refund)**: `POST /api/v1/open/esim/cancel`
    *   Available if `smdpStatus` is `RELEASED` and no data has been used.
*   **Suspend/Unsuspend/Revoke**: 
    *   `POST /api/v1/open/esim/suspend`
    *   `POST /api/v1/open/esim/unsuspend`
    *   `POST /api/v1/open/esim/revoke` (Non-refundable)

### 3. Monitoring & Management
*   **Query Profile Status**: `POST /api/v1/open/esim/query`
    *   Provides QR Code URL, ICCID, SMDP+ address, and activation codes.
    *   Includes `orderUsage` (updated every 2-3h).
*   **Usage Tracking**: `POST /api/v1/open/esim/usage/query`
    *   Batch check usage for up to 10 eSIMs.
*   **Balance Query**: `POST /api/v1/open/balance/query`
    *   Returns merchant account balance (*10000).
*   **Send SMS**: `POST /api/v1/open/esim/sendSms`
    *   Send custom messages to supported eSIMs.

### 4. Webhooks
*   **Register Webhook**: `POST /api/v1/open/webhook/save`
*   **Query Webhook**: `POST /api/v1/open/webhook/query`

---

## Visual States Reference
| Status (`esimStatus`) | Description |
| --- | --- |
| `GOT_RESOURCE` | Profile ready, but not used. |
| `IN_USE` | Active and consuming data. |
| `USED_UP` | Data volume depleted. |
| `USED_EXPIRED` | Time period lapsed. |
| `CANCEL` | Refunded. |
| `SUSPENDED` | Paused by merchant. |

---

## Technical Notes
*   **Pricing**: All prices in the API are `value * 10,000`. SDK DTOs will normalize this to standard decimal format.
*   **Data Usage**: `orderUsage` is not real-time; expect updates every 2-3 hours.
*   **Idempotency**: Use `transactionId` in all order and top-up requests to prevent duplicate charges.

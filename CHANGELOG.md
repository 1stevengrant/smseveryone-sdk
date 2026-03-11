# Changelog

All notable changes to this package will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-03-11

### Added

- SMS campaign management (send, schedule, modify, delete, pause, unpause, status)
- Delivery receipt status checking with typed enums for all status and error codes
- Reply retrieval with date, day, and originator filtering
- Webhook reply parsing for inbound SMS
- Account settings and credit balance retrieval
- Sub-account credit management
- Opt-out list management (add, delete, list)
- CRM contact list management (list, details, create, append, remove, delete)
- Send to CRM lists directly
- MSISDN formatting helper for Australian numbers
- Laravel service provider with auto-discovery
- Facade with full IDE autocomplete support
- Publishable configuration
- Comprehensive enum sets: `ApiErrorCode`, `DeliveryReceiptStatus`, `DeliveryErrorCode`, `CampaignAction`, `CrmAction`, `OptOutAction`
- OpenAPI 3.1 specification

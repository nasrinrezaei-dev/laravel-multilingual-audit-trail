<?php

namespace NasrinrezaeiDev\LaravelMultilingualAuditTrail\Enums;

/**
 * The kind of lifecycle event that produced an audit entry.
 * These are fixed and package-defined — unlike the action identifier
 * (a free-form string or your own enum), which is application-specific.
 */
enum AuditEvent: string
{
    case Insert = 'insert';
    case Update = 'update';
    case Delete = 'delete';
    case Action = 'action';
}

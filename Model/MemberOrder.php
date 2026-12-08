<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Smithy\Core\Model;

/**
 * Orders structure members the same way for generated and loaded schemas.
 *
 * Members with `@required` come first, then members with an emitted
 * default, then the rest. Each group keeps model order.
 *
 * @internal
 */
final class MemberOrder
{
    private function __construct() {}

    /**
     * Order structure members.
     *
     * @param array<string, array<string, mixed>> $members Member name to
     *     definition, in model order.
     * @param bool $clientOptional True when the structure is an operation
     *     input or carries `@input`, which makes every member client
     *     optional.
     *
     * @return array<string, array<string, mixed>> Ordered members.
     */
    public static function sort(array $members, bool $clientOptional): array
    {
        $required = [];
        $defaulted = [];
        $optional = [];
        foreach ($members as $name => $member) {
            if (isset($member['traits']['smithy.api#required'])) {
                $required[$name] = $member;
            } elseif (self::isDefaulted($member, $clientOptional)) {
                $defaulted[$name] = $member;
            } else {
                $optional[$name] = $member;
            }
        }

        return \array_merge($required, $defaulted, $optional);
    }

    /**
     * Return true when a member has a default that generated code emits.
     *
     * The default counts when the member is not client optional and its
     * value is a scalar or an empty list or map.
     *
     * @param array<string, mixed> $member Member definition.
     * @param bool $clientOptional True when the structure makes every
     *     member client optional.
     */
    public static function isDefaulted(
        array $member,
        bool $clientOptional
    ): bool
    {
        $traits = $member['traits'] ?? [];
        if ($clientOptional
            || !\is_array($traits)
            || isset($traits['smithy.api#clientOptional'])
            || !\array_key_exists('smithy.api#default', $traits)
        ) {
            return false;
        }

        $value = $traits['smithy.api#default'];

        return \is_bool($value)
            || \is_int($value)
            || \is_float($value)
            || \is_string($value)
            || $value === [];
    }
}

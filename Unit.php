<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Smithy\Core;

use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\ShapeType;

/**
 * The Smithy unit type (`smithy.api#Unit`): an empty structure.
 *
 * Generated clients use this one class for every operation input or output
 * and union variant that targets the unit type, so the generator writes no
 * unit class that a modeled shape named `Unit` could clash with. It has the
 * array traits whatever a client enables, because one class serves every
 * client.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class Unit implements SerializableStructInterface, \ArrayAccess
{
    use ArraySerializableTrait;
    use FromMembersTrait;
    use ReadonlyArrayAccessTrait;

    private static ?Schema $schema = null;

    public function __construct() {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return self::$schema ??= new Schema(
            id: 'smithy.api#Unit',
            type: ShapeType::Structure,
            members: []
        );
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void {}

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return null;
    }
}

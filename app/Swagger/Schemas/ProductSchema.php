<?php

namespace App\Swagger\Schemas;

/**
 * @OA\Schema(
 *     schema="Product",
 *     type="object",
 *     title="Product",
 *     required={"name","price","quantity"},
 *
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="category_id", type="integer", example=2),
 *     @OA\Property(property="name", type="string", example="iPhone 15"),
 *     @OA\Property(property="price", type="number", example=899.99),
 *     @OA\Property(property="description", type="string", example="Latest iPhone model"),
 *     @OA\Property(property="quantity", type="integer", example=5),
 *     @OA\Property(property="created_at", type="string", example="2024-01-01 12:00:00"),
 *     @OA\Property(property="updated_at", type="string", example="2024-01-01 12:00:00")
 * )
 */
class ProductSchema {}

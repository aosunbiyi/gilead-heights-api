<?php

function generateSlug($text)
{
    $slug = strtolower(trim($text));

    $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);

    $slug = trim($slug, '-');

    return $slug;
}
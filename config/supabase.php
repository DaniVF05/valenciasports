<?php
require_once __DIR__ . '/../models/SupabaseClient.php';

function getSupabase() {
    return new SupabaseClient(
        $_ENV['SUPABASE_URL'],
        $_ENV['SUPABASE_KEY']
    );
}
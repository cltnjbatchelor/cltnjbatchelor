<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Return portfolio project information.
 */

function cltnjbatchelor_get_projects() {
    
    return array(

       array(
            'name' => 'CLTNJBATCHELOR',
            'description' => 'My personal portfolio website documenting my journey through faith, technology and personal growth.',
            'category' => 'Web Development',
            'status' => 'In Development',
            'accent' => 'green'
        ),

        array(
            'name' => 'Sophie AI',
            'description' => 'A personal AI assistant designed to help manage daily routines, schedules and personal projects.',
            'category' => 'Artificial Intelligence',
            'status' => 'In Development',
            'accent' => 'blue'
        ),

        array(
            'name' => 'Crypto Trading Bot',
            'description' => 'A planned automated cryptocurrency trading system with market analysis and risk management.',
            'category' => 'Financial Technology',
            'status' => 'Planned',
            'accent' => 'red'
        )

    );

}
<?php
/**
 * @see https://github.com/artesaos/seotools
 */

return [
    'meta' => [
        /*
         * The default configurations to be used by the meta generator.
         */
        'defaults'       => [
            'title'        => "SS Automation Solution P. Ltd &#8211; Industrial Automation And Robotic Solutions", // set false to total remove
            'titleBefore'  => false, // Put defaults.title before page title, like 'It's Over 9000! - Dashboard'
            'description'  => 'SS Automation is an innovative technology solutions company specializing in Discrete solution, Product Engineering, Process Engineering, Manufacturing Engineering, Relevant process aids by providing unmanned solutions to execute production. We develop a transparent, value-based relationship, leveraging the extensive experience of our team to provide advanced solutions to a wide range of technology segments that enable our customers to successfully accomplish their business goals.', // set false to total remove
            'separator'    => ' - ',
            'keywords'     => [],
            'canonical'    => false, // Set to null or 'full' to use Url::full(), set to 'current' to use Url::current(), set false to total remove
            'robots'       => false, // Set to 'all', 'none' or any combination of index/noindex and follow/nofollow
        ],
        /*
         * Webmaster tags are always added.
         */
        'webmaster_tags' => [
            'google'    => null,
            'bing'      => null,
            'alexa'     => null,
            'pinterest' => null,
            'yandex'    => null,
            'norton'    => null,
        ],

        'add_notranslate_class' => false,
    ],
    'opengraph' => [
        /*
         * The default configurations to be used by the opengraph generator.
         */
        'defaults' => [
            'title'       => 'SS Automation Solution P. Ltd &#8211; Industrial Automation And Robotic Solutions', // set false to total remove
            'description' => 'SS Automation is an innovative technology solutions company specializing in Discrete solution, Product Engineering, Process Engineering, Manufacturing Engineering, Relevant process aids by providing unmanned solutions to execute production. We develop a transparent, value-based relationship, leveraging the extensive experience of our team to provide advanced solutions to a wide range of technology segments that enable our customers to successfully accomplish their business goals.', // set false to total remove
            'url'         => false, // Set null for using Url::current(), set false to total remove
            'type'        => false,
            'site_name'   => false,
            'images'      => [],
        ],
    ],
    'twitter' => [
        /*
         * The default values to be used by the twitter cards generator.
         */
        'defaults' => [
            //'card'        => 'summary',
            //'site'        => '@LuizVinicius73',
        ],
    ],
    'json-ld' => [
        /*
         * The default configurations to be used by the json-ld generator.
         */
        'defaults' => [
            'title'       => 'SS Automation Solution P. Ltd &#8211; Industrial Automation And Robotic Solutions', // set false to total remove
            'description' => 'SS Automation is an innovative technology solutions company specializing in Discrete solution, Product Engineering, Process Engineering, Manufacturing Engineering, Relevant process aids by providing unmanned solutions to execute production. We develop a transparent, value-based relationship, leveraging the extensive experience of our team to provide advanced solutions to a wide range of technology segments that enable our customers to successfully accomplish their business goals.', // set false to total remove
            'url'         => false, // Set null for using Url::current(), set false to total remove
            'type'        => 'WebPage',
            'images'      => [],
        ],
    ],
];

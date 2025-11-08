@extends('layouts.app')

@section('content')
    @php
     $showTimeline = true; 

        $entity = old('business_entity_type', $onboarding->business_entity_type ?? 'sole');
        $businessData = [
            'lodging' => [
                '3501-Hotel Inn Express', '3502-Best Western Hotels', '3503-Sheraton Hotels', '3504-Hilton Hotels', '3505-Forte Hotels',
                '3506-Golden Tulip Hotels', '3507-Friendship Inns', '3508-Quality Inns,Quality Suites', '3509-Marriott Hotels',
                '3510-Days Inn,Daystop', '3511-Arabella Hotels', '3512-Inter-Coninental Hotels', '3513-Westin Hotels',
                '3514-Hotels/Motels/Inn/Resorts', '3415-Rodeway Inn', '3516-La Quinta Motor Inns', '3517-Americanna Hotels',
                '3518-Sol Hotels', '3519-Pullman international Hotels', '3520-Meridien Hotels', '3521-Crest Hotels(Seeforte Hotels)',
                '3522-Tokyo Hotels', '3523-Pennsula Hotel', '3524-Welcomgroup Hotels', '3525-Dunfey Hotels', '3526-Prince Hotels',
                '3527-Downtowner-Passport Hotel', '3528-Red Lion hotels,Red Lion Inn', '3529-Cp Hotels',
                '3530-Renaissance Hotel,Stouffer Hotels', '3531-Astir Hotels', '3532-Sun Route Hotels', '3533-Southern Pacific Hotels',
                '3533-Hotel Ibis', '3534-Southern Pacific Hotels', '3535-Hilton Internation', '3536-Amfac Hotels', '3537-Ana Hotel',
                '3538-Concorde Hotels', '3539-Summerfield Suites Hotel', '3540-Iberotel Hotels', '3541-Hotel Okura', '3542-Royal Hotels',
                '3543-Four Seasons Hotels', '3544-Ciga Hotels', '3545-Shangri-La International', '3546-Sierra Suites Hotels',
                '3547-Hotels/Motels/Inns/Restarts', '3548-Hoteles Melia', '3549-Auberge Des Governeurs', '3550-Regal 8 Inns',
                '3551-Mirage Hotel And Casino', '3552-Coast Hotels', '3553-Park Inns International', '3554-Hotels/Motels/Inns/Resorts',
                '3555-Treasure Island Hotel & Casino', '3556-Hotels/Motels/Inns/Resorts', '3557-Hotels/Motels/Inns/Resorts',
                '3558-Jolly Hotels', '3559-Hotels/Motels/Inns/Resorts', '3560-Hotels/Motels/Inns/Resorts',
                '3561-Hotels/Motels/Inns/Resorts', '3562-Comfort Inns', '3563-Journey\'S End Motls',
                '3564-Sam Town Hotel & Casino', '3565-Relax Inns', '3566-Hotels/Motels/Inns/Reso', '3567-Hotels/Motels/Inns/Resorts',
                '3568-Ladbroke Hotels', '3569-Hotels/Motels Inns Resorts', '3570-Forum Hotels', '3571-Hotels/Motels Inns Resorts',
                '3572-Miyako Hotels', '3573-Sandman Hotels', '3574-Venture Inns', '3575-Vagabond Hotels',
                '3576-Hotels/Motels Inns Resorts', '3577-Mandarin Oriental Hotel', '3578-Hotels/Motels/Inns/Resorts',
                '3579-Hotel Mercure', '3580-Hotels/Motels/Inns/Resorts', '3581-Delta Hotel', '3582-California Hotel & Casino',
                '3583-Sas Hotels', '3584-Princess Hotels International', '3585-Hungar Hotels', '3586-Sokos Hotels',
                '3587-Doral Hotels', '3588-Helmsley Hotels', '3589-Hotels/Motels Inns Resorts', '3590-Fairmont Hotels',
                '3591-Sonesta Hotels', '3592-Omni Hotels', '3593-Cunard Hotels', '3594-Hotels/Motels Inns Resorts',
                '3595-Hospitality International', '3596-Hotels/Motels Inns Resorts', '3597-Hotels/Motels Inns Resorts',
                '3598-Regent Intonautices', '3599-Pannonia Hotels', '3600-Hotels/Motels/Inns/Resorts', '3601-Hotels/Motels/Inns/Resorts',
                '3602-Hotels/Motels/lans/Resorts', '3603-Noah\'S Hotels', '3604-Hotels/Motels/Inns/Resorts',
                '3605-Hotels/Motels/Inns/Resorts', '3606-Hotels/Motels/Inns/Resorts', '3607-Hotels/Motels/Inns/Resorts',
                '3608-Hotels/Motels/Inns/Resorts', '3609-Hotels/Motels/Inns/Resorts', '3610-Hotels/Motels/Inns/Resorts',
                '3611-Hotels/Motels/Inns/Resorts', '3612-Movenpick Hotels', '3613-Hotels/Motels/Inns/Resorts',
                '3614-Hotels/Motels Inns Resorts', '3615-Travelodge', '3616-Hotels Motels Ins Resorts',
                '3617-Hotels/Motels/Inns/Resorts', '3618-Hotels/Motels/Inns/Resorts', '3619-Hotels/Motels/Inns/Resorts',
                '3620-Telford International', '3621-Hotels/Motels/Inns/Resorts', '3622-Merlin Hotels', '3623-Dorint Hotels',
                '3624-Lady Luck Hotel And Casino', '3625-Hotle Universale', '3626-Prince Hotels', '3627-Hotels/Motels/Inns/Resorts',
                '3628-Excalibur And Casino', '3629-Dan Hotels', '3630-Hotels/Motels/Inns/Resorts', '3631-Sleep Inns',
                '3632-The Phoenician', '3633-Rank Hotels', '3634-Swissotel', '3635-Reso Hotels', '3636-Sarova Hotels',
                '3637-Ramada Inns, Ramada Limited', '3638-Howard Johnson', '3639-Mount Charlotte Thistle', '3640-Hyatt Hotel',
                '3641-Sofitel Hotels', '3642-Novotel Hotels', '3643-Steigenberger Hotels', '3644-Econo Lodges',
                '3645-Queens Moat Houses', '3646-Swallow Hotels', '3647-1lusa Hotels', '3648-De Vere Hotels',
                '3649-Radisson Hotels', '3650-Red Rook Inns', '3651-Imperial London Hotel', '3652-Embassy Hotels',
                '3653-Penta 1Hotels', '3654-Loews Hotels', '3655-Scandic Hotels', '3656-Sara Hotels', '3657-Oberoi Hotels',
                '3658-Otani Hotels', '3659-Taj Hotels International', '3660-Knights Inns', '3661-Metropole Hotels',
                '3662-Circus Circus Hotel & Casino', '3663-Hoteles El Presiden', '3664-Flag Inn', '3665-Hampton Inns',
                '3666-Stakis Hotels', '3667-11otels/Motels/Inns/Resorts', '3668-Maritim Hotels',
                '3669-Eldorado Hotel And Casino', '3670-Arcard Hotels', '3671-Arctia Hotels', '3672-Campaniel Hotels',
                '3673-lbusz Hotels', '3674-Rantasipi Hotels', '3675-Interhotel Cedok', '3676-Monte Carlo Hotel & Casino',
                '3677-Climat Defrance Hotels', '3698-Harley Hotels', '3699-Midway Motor Lodge', '3700-Motel 6',
                '3701-Guest Quarters (Formally Pickett Suite Hotels)', '3702-The Registry Hotels', '3703-Residence Inns',
                '3704-Royce Hotels', '3705-Sandman Inı', '3706-Shilo Inns', '3707-Shoncy\'S Inns', '3708-Virgin River Hotel & Casino',
                '3709-Super8 Motels', '3710-The Ritz Carlton Hotels', '3711-Flag Inns (Ausralia)', '3712-Golden Cham Hotel',
                '3713-Quality Pacific Hotel', '3714-Four Seasons Hotel (Australia)', '3715-Farifield Inn', '3716-Carlton Hotels',
                '3717-City Lodge Hotels', '3718-Karos Hotels', '3719-Protea Hotels', '3720-Southern Sun Hotels',
                '3721-Hilton Conrad', '3722-Wyndham Hotel And Resorts', '3723-Rica Hotels', '3724-Inernor Hotels',
                '3725-Seaines Planation', '3726-Rio Suites', '3727-Broadmoor Hotel', '3728-Bally\'S Hotel And Casino',
                '3729-John Ascuaga Snugget', '3730-Mgm Grand Hotel', '3731-Harrah\'S Hotels And Casinos', '3732-Opryland Hotel',
                '3733-Boca Raton Resort', '3734-Harvey/Bristol Hotels', '3735-Masters Economy Inns',
                '3736-Colorado Belle Edgewater Resort', '3737-Riviera Hotel And Casino'
            ],
            'business1' => [
                '7511-Truck Stop', '7311-Advertising Services', '7321-Consumer Credit Reporting Agencies',
                '7332-Blueprinting And Photocopying Services', '7333-Commercial Photography, Art And Graphics',
                '7338-Quick Copy, Reproduction And Blueprinting Services', '7339-Stenographic And Secretarial Support Services',
                '7342-Exterminating And Disinfecting Services', '7349-Cleaning And Maintenance, Janitorial Services',
                '7361-Employment Agencies, Temporary Help Services',
                '7372-Computer Programming, Integrated Systems Design And Data Processing Services',
                '7375-Information Retrieval Services', '7379-Computer Maintenance And Repair Services, Not Elsewhere Classified',
                '7392-Management, Consulting, And Public Relations Services',
                '7393-Protective And Security Services - Including Armored Carsand Guard Dogs',
                '7394-Equipment Rental And Leasing Services, Tool Rental, Furniture Rental, And Appliance Rental',
                '7395-Photofinishing Laboratories, Photo Developing', '7399-Business Services, Not Elsewhere Classified',
                '7512-Car Rental Companies (Not Listed Below)', '7513-Truck And Utility Trailer Rentals',
                '7519-Motor Home And Recreational Vehicle Rentals', '7523-Automobile Parking Lots And Garages',
                '7531-Automotive Body Repair Shops', '7534-Tire Re-Treading And Repair Shops', '7535-Paint Shops - Automotive',
                '7538-Automotive Service Shops', '7542-Car Washes', '7549-Towing Services', '7622-Radio Repair Shops',
                '7623-Air Conditioning And Refrigeration Repair Shops', '7629-Electrical And Small Appliance Repair Shops',
                '7631-Watch, Clock, And Jewelry Repair', '7641-Furniture, Furniture Repair, Andfurniture Refinishing',
                '7692-Welding Repair', '7699-Repair Shops And Related Services -Miscellaneous', '7800-Government-Owned Lotteries',
                '7801-Government-Licensed On-Line Casinos (On-Line Gambling)', '7802-Government-Licensed Horse/Dog Racing',
                '7829-Motion Pictures And Video Tape Production And Distribution', '7832-Motion Picture Theaters',
                '7841-Video Tape Rental Stores', '7911-Dance Halls, Studios And Schools',
                '7922-Theatrical Producers (Except Motion Pictures), Ticket Agencies',
                '7929-Bands, Orchestras, And Miscellaneous Entertainers (Not Elsewhere Classified)',
                '7932-Billiard And Pool Establishments', '7933-Bowling Alleys',
                '7941-Commercial Sports, Athleticfields, Professional Sport Clubs, And Sport Promoters',
                '7991-Tourist Attractions And Exhibits', '7992-Golf Courses - Public', '7993-Video Amusement Game Supplies',
                '7994-Video Game Arcades/Establishments',
                '7995-Betting (Including Lottery Tickets, Casino Gaming Chips, Off-Track Betting And Wagers At Race Tracks)',
                '7996-Amusement Parks, Camivals, Circuses,Fortune Tellers',
                '7997-Membership Clubs (Sports, Recreation, Athletic), Country Clubs, And Private Golf Courses',
                '7998-Aquariums, Sea-Aquariums, Dolphinariums', '7999-Recreation Services (Not Elsewhere Classified)',
                'All-Business Services'
            ],
            'agriculture' => [
                '0742-Veterinary Services', '0763-Agricultural Co-Operatives', '0780-Horticultural Services, Landscaping Services',
                'All - Agricultural Services'
            ],
            'contractual' => [
                '1520-General Contractors-Residential And Commercial',
                '1711-Air Conditioning Contractors - Sales And Installation, Heating Contractors - Sales, Service, Installation',
                '1731-Electrical Contractors',
                '1740-Insulation - Contractors, Masonry, Stonework Contractors, Plastering Contractors, Stonework And Masonry Contractors, Tile Settings Contractors',
                '1750-Carpentry Contractors',
                '1761-Roofing - Contractors, Sheet Metal Work - Contractors, Siding - Contractors',
                '1771-Contractors - Concrete Work', '1799-Contractors - Special Trade, Not Elsewhere Classified',
                '2741-Miscellaneous Publishing And Printing', '2791-Typesetting. Plate Making, & Related Services',
                '2842-Specialty Cleaning, Polishing, And Sanitation Preparations', 'All-Contracted Services'
            ],
            'airline' => [
                '3000-Air United Airlines', '3001-American Airlines', '3002-Pan American', '3003-Eurofly', '3004-Trans World Airlines',
                '3005-British Airways', '3006-Japan Airlines', '3007-Airfrance', '3008-Lufthansa', '3009-Air Canada',
                '3010-Klm (Royal Dutch Airlines)', '3011-Aeroflot', '3012-Air Qantas', '3013-Air Alitalia',
                '3014-Saudi Arabian Airlines', '3015-Swissair', '3016-Airline Sas', '3017-South African Airways',
                '3018-Air Varig (Brazil)', '3019-Germanwings', '3020-Air-India', '3021-Air Algerie', '3022-Philippine Airlines',
                '3023-Air Mexicana', '3024-Pakistan International', '3025-Airnew Zealand', '3026-Emirates Airlines',
                '3027-Airline Uta/Interair', '3028-Air Malta', '3029-Air Sabena', '3030-Aerolineas Argentinas',
                '3031-Olympic Airways', '3032-Air El ΑΙ', '3033-Ansett Airlines', '3034-Australian Airlines',
                '3035-Airline Tap (Portugal)', '3036-Air Vasp (Brazil)', '3037-Egyptair', '3038-Kuwait Airways'
            ],
            'carrental' => [
                '3351-Affiliated Auto Rental', '3352-American Intl Rent-A-Car', '3353-Brooks Rent-A-Car', '3354-Action Auto Rental',
                '3355-Sixt Car Rental', '3356-Car Rental', '3357-Hertz Rent-A-Car', '3358-Car Rental', '3359-Payless Car Rental',
                '3360-Snappy Car Rental', '3361-Airways Rent-A-Car', '3362-Altra Auto Rental', '3363-Car Rental',
                '3364-Agency Rent-A-Car', '3365-Car Rental', '3366-Budget Rent-A-Car', '3367-Car Rental',
                '3368-Holiday Rent-A-Wreck', '3369-Car Rental', '3370-Rent-A-Wreck', '3371-Car Rental', '3372-Car Rental',
                '3373-Car Rental', '3374-Car Rental', '3375-Car Rental', '3376-Ajax Rent-A-Car', '3377-Car Rental',
                '3378-Car Renta', '3379-Car Rental', '3380-Car Rental', '3381-Europ Car', '3382-Car Rental', '3383-Car Rental',
                '3384-Car Rental', '3385-Tropical Rent-A-Car', '3386-Showcase Rental Cars', '3387-Alamo Rent-A-Car',
                '3388-Car Rental', '3389-Avis Rent-A-Car'
            ],
            'transport' => [
                '4011-Railroads', '4111-Local/Suburban Commuter Passenger Transportation - Railroads, Feries, Local Water Transportation.',
                '4112-Passenger Railways', '4119-Ambulance Services', '4121-Taxicabs And Limousines',
                '4131-Bus Lines, Including Charters, Tour Buses',
                '4214-Motorfreight Carriers, Moving And Storage Companies, Trucking - Local/Long Distance, Delivery Services - Local',
                '4215-Courier Services - Air Or Ground, Freightforwarders', '4225-Public Warehousing, Storage',
                '4411-Cruise And Steamship Lines', '4457-Boat Rentals And Leases', '4468-Marinas, Marine Service, And Supplies',
                '4511-Airlines, Air Carriers (Not Listed Elsewhere)', '4582-Airports, Airport Terminals, Flyingfields',
                '4722-Travel Agencies And Tour Operations', '4723-Package Tour Operators (For Use In Germany Only)',
                '4784-Toll And Bridgefees', '4789-Transportation Services, Not Elsewhere Classified)', 'All - Transportation Services'
            ],
            'utility' => [
                '4812-Telecommunications Equipment Including Telephone Sales', '4814-Fax Services, Telecommunication Services',
                '4815-Visaphone', '4816-Computernetwork Services', '4821-Telegraph Services', '4829-Money Orders - Wire Transfer',
                '4899-Cable And Other Pay Television (Previously Cable Services)',
                '4900-Electric, Gas, Sanitary And Water Utilities', 'All- Utility Services'
            ],
            'clothing' => [
                '5611-Men\'S And Boy\'S Clothing And Accessories Stores', '5621-Women\'S Ready-To-Wear Stores',
                '5631-Women\'S Accessory And Specialty Shops', '5641-Children\'S And Infant\'S Wear Stores',
                '5651-Family Clothing Stores', '5655-Sports Apparel, Riding Apparel Stores', '5661-Shoe Stores',
                '5681-Furriers Andfur Shops', '5691-Men\'S And Women\'S Clothing Stores', '5697-Tailors, Seamstress. Mending. And Alterations',
                '5698-Wig And Toupee Stores', '5699-Miscellaneous Apparel And Accessory Shops', 'All-Clothing Stores'
            ],
            'retailoutlet' => [
                '5013-Motor Vehicle Supplies Andnew Parts', '5021-Office And Commercialfurniture',
                '5039-Construction Materials, Not Elsewhere Classified',
                '5044-Office, Photographic, Photocopy, And Microfilm Equipment',
                '5045-Computers, Computer Peripheral Equipment, Software', '5046-Commercial Equipment, Not Elsewhere Classified',
                '5047-Medical, Dental Ophthalmic. Hospital Equipment And Supplies', '5051-Metal Service Centers And Offices',
                '5065-Electrical Parts And Equipment', '5072-Hardware Equipment And Supplies',
                '5074-Plumbing And Heating Equipment And Supplies', '5085-Industrial Supplies. Not Elsewhere Classified',
                '5094-Precious Stones And Metals, Watches And Jewelry', '5099-Durable Goods. Not Elsewhere Classified',
                '5111-Stationery. Office Supplies. Printing. And Writing Paper',
                '5122-Drugs. Drug Proprietors, And Druggist\'S Sundries',
                '5131-Piece Goods, Notions. And Other Dry Goods', '5137-Men\'S Women\'S And Children\'S Uniforms And Commercial Clothing',
                '5139-Commercialfootwear', '5169-Chemicals And Allied Products, Not Elsewhere Classified',
                '5172-Petroleum And Petroleum Products', '5192-Books, Periodicals, Andnewspapers',
                '5193-Florists\' Supplies, Nursery Stock Andflowers', '5198-Paints, Varnishes, And Supplies',
                '5199-Non-Durable Goods, Not Elsewhere Classified', '5200-Home Supply Warehouse Stores',
                '5211-Lumber And Building Materials Stores', '5231-Glass, Paint, And Wallpaper Stores', '5251-Hardware Stores',
                '5261-Nurseries - Lawn And Garden Supply Store', '5271-Mobile Home Dealers', '5300-Wholesale Clubs',
                '5309-Dutyfree Store', '5310-Discount Stores', '5311-Department Stores', '5331-Variety Stores',
                '5399-Misc. General Merchandise', '5411-Grocery Stores, Supermarkets', '5422-Meat Provisioners -Freezer And Locker'
            ],
            'misc' => [
                '5712-Furniture, Homefurnishings, And Equipment Stores, Exceptappliances', '5713-Floor Covering Stores',
                '5714-Drapery, Window Covering And Upholstery Stores', '5718-Fireplace,Fireplace Screens, And Accessories Stores',
                '5719-Miscellaneous Homefurnishing Specialty Stores', '5722-Household Appliance Stores', '5732-Electronic Sales',
                '5733-Music Stores, Musical Instruments, Piano Sheet Music', '5734-Computer Software Stores', '5735-Record Shops',
                '5811-Caterers', '5812-Eating Places And Restaurants',
                '5813-Drinking Places (Alcoholic Beverages), Hars, Taverns, Cocktail Lounges, Nightclubs And Discotheques',
                '5814-Fastfood Restaurants', '5815-Digital Goods: Media. Books, Movies, Music', '5816-Digital Goods: Games',
                '5817-Digital Goods: Applications (Excludes Gunes)', '5818-Digital Goods: Large Digital Goods Merchant',
                '5832-Antique Shops - Sales, Repairs, And Restoration Services',
                '5962-Direct Marketing - Travel Related Arrangements Services', '5963-Door-To-Door Sales',
                '5964-Direct Marketing - Catalog Merchant', '5965-Direct Marketing - Catalog And Catalog And Retail Merchant',
                '5966-Direct Marketing-Outbound Telemarketing Merchant', '5967-Direct Marketing - Inbound Teleservices Merchant',
                '5968-Direct Marketing - Continuity/Subscription Merchant', '5969-Direct Marketing -Not Elsewhere Classified',
                '5970-Artist\'S Supply And Craft Shops', '5971-Art Dealers And Galleries',
                '5972-Stamp And Coin Stores - Philatelic Andnumismatic Supplies', '5973-Religious Goods Stores',
                '5975-Hearing Aids - Sales, Service, And Supply Stores', '5976-Orthopedic Goods Prosthetic Devices',
                '5977-Cosmetic Stores', '5978-Typewriter Stores - Sales, Rental, Service',
                '5983-Fuel-Fuel Oil. Wood, Coal, Liquefied Petroleum', '5992-Florists', '5993-Cigar Stores And Stands',
                '5994-News Dealers Andnewsstands', '5995-Pet Shops, Petfoods, And Supplies Stores',
                '5996-Swimming Pools - Sales, Service, And Supplies', '5997-Electric Razor Stores - Sales And Service',
                '5998-Tent And Awning Shops', '5999-Miscellaneous And Specialty Retail Stores',
                '6010-Financial Institutions - Manual Cash Disbursements', '6011-Financial Institutions - Manual Cash Disbursements',
                '6012-Financial Institutions - Merchandise And Services',
                '6051-Non-Financial Institutions-Foreign Currency, Money Orders (Not Wire Transfer) And Travelers Cheques',
                '6211-Security Brokers/Dealers', '6300-Insurance Sales, Underwriting. And Premiums',
                '6381-Insurance Premiums, (No Longer Validforfirst Presentment Work)',
                '6399-Insurance, Not Elsewhere Classified (No Longer Validforfirst Presentment Work)',
                '6513-Real Estate Agents And Managers - Rentals',
                '7011-Lodging-Hotels, Motels, Resorts. Central Reservation Services (Not Elsewhere Classified)', '7012-Timeshares',
                '7032-Sporting And Recreational Camps', '7033-Trailer Parks And Camp Grounds',
                '7210-Laundry, Cleaning. And Garment Services', '7211-Laundry-Family And Commercial',
                '7032-Sporting And Recreational Camps', '7033-Trailer Parks And Camp Grounds',
                '17210-Laundry, Cleaning, And Garment Services', '7211-Laundry-Family And Commercial', '7216-Dry Cleaners',
                '7217-Carpet And Upholstery Cleaning', '7221-Photographic Studios', '7230-Barber And Beauty Shops',
                '7251-Shop Repair Shops And Shoe Shine Parlors, And Hat Cleaning Shops', '7261-Funeral Service And Crematories',
                '7273-Dating And Escort Services', '7276-Tax Preparation Service',
                '7277-Counseling Service - Debt, Marriage, Personal', '7278-Buying Shopping Services. Clubs',
                '7296-Clothing Rental - Costumes, Formal Wear, Uniforms', '7297-Massage Parlors',
                '7298-Health And Beauty Shops', '7299-Miscellaneous Personal Services (Not Elsewhere Classifies)',
                'All-Miscellaneous Stores'
            ],
            'pfservice' => [
                '8011-Doctors And Physicians (Not Elsewhere Classified)', '8021-Dentists And Orthodontists', '8031-Osteopaths',
                '8041-Chiropractors', '8042-Optometrists And Ophthalmologists', '8043-Opticians, Opticians Goods And Eyeglasses',
                '8044-Opticians, Optical Goods, Arid Eyeglasses (No Longer Validforfirst Presentments)',
                '8049-Podiatrists And Chiropodists', '8050-Nursing And Personal Carefacilities', '8062-Hospitals',
                '8071-Medical And Dental Laboratories',
                '8099-Medical Services And Health Practitioners (Not Elsewhere Classified)',
                '8111-Legal Services And Attorneys', '8211-Elementary And Secondary Schools',
                '8220-Colleges, Junior Colleges, Universities, And Professionalschools', '8241-Correspondence Schools',
                '8244-Business And Secretarial Schools', '8249-Vocational Schools And Trade Schools',
                '8299-Schools And Educational Services (Not Elsewhere Classified)', '8351-Child Care Services',
                '8398-Charitable And Social Service Organizations', '8641-Civic, Fraternal, And Social Associations',
                '8651-Political Organizations', '18661-Religious Organizations', '8675-Automobile Associations',
                '8699-Membership Organizations (Not Elsewhere Classified)', '8734-Testing Laboratories (Non-Medical)',
                '8911-Architectural - Engineering And Surveying Services', '8931-Accounting, Auditing, And Bookkeeping Services',
                '8999-Professional Services (Not Elsewhere Defined)',
                'All-Professional Services and Membership Organizations'
            ],
            'govt' => [
                '9211-Court Costs, Including Alimony And Child Support', '9222-Fines', '9223-Bail And Bond Payments',
                '9311-Tax Payments', '9399-Government Services (Not Elsewhere Classified)', '9402-Postal Services - Government Only',
                '9701-Visa Credential Service (For Visa Only)', '9702-Gcas Emergency Services (For Visa Only)',
                '9950-Intra- Company Purchases (For Visa Only)', 'All-Government Services'
            ],
            'all' => [
                'All Services'
            ],
        ];
    @endphp

    <div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold mb-4">Step 2: Business Information <span class="ml-2 px-2 py-0.5 text-sm font-semibold bg-red-100 text-red-700 rounded">{{ ucfirst($entity) }}</span></h2>
        <form action="{{ route('onboarding.saveStep', 2) }}" method="POST">
            @csrf
            <div class="grid grid-cols-3 gap-6">
                <div>
                    <label class="block font-semibold">Business Legal Name <span class="text-red-600">*</span></label>
                    <input name="business_legal_name" value="{{ old('business_legal_name', $onboarding->business_legal_name ?? '') }}" class="border p-2 rounded w-full" />
                    @error('business_legal_name')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block font-semibold">Brand Name <span class="text-red-600">*</span></label>
                    <input name="brand_name" value="{{ old('brand_name', $onboarding->brand_name ?? '') }}" class="border p-2 rounded w-full" />
                    @error('brand_name')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block font-semibold">Store Name <span class="text-red-600">*</span></label>
                    <input name="store_name" value="{{ old('store_name', $onboarding->store_name ?? '') }}" class="border p-2 rounded w-full" />
                    @error('store_name')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block font-semibold"> Merchant Website <span class="text-red-600">*</span></label>
                    <input name="merchant_website" value="{{ old('merchant_website', $onboarding->merchant_website ?? '') }}" class="border p-2 rounded w-full" />
                    @error('merchant_website')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block font-semibold">Registered Address <span class="text-red-600">*</span></label>
                    <input name="address" value="{{ old('registered_address', $onboarding->registered_address ?? '') }}" class="border p-2 rounded w-full" />
                    @error('registered_address')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block font-semibold">PIN Code <span class="text-red-600">*</span></label>
                    <input name="pin_code" value="{{ old('pin_code', $onboarding->pin_code ?? '') }}" class="border p-2 rounded w-full" />
                    @error('pin_code')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block font-semibold">State <span class="text-red-600">*</span></label>
                    <input name="state" value="{{ old('state', $onboarding->state ?? '') }}" class="border p-2 rounded w-full" />
                    @error('state')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block font-semibold">District <span class="text-red-600">*</span></label>
                    <input name="district" value="{{ old('district', $onboarding->district ?? '') }}" class="border p-2 rounded w-full" />
                    @error('district')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block font-semibold">City <span class="text-red-600">*</span></label>
                    <input name="city" value="{{ old('city', $onboarding->city ?? '') }}" class="border p-2 rounded w-full" />
                    @error('city')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block font-semibold">Establishment Year <span class="text-red-600">*</span></label>
                    <select name="establishment_year" class="border p-2 rounded w-full">
                        <option value="">Select Establishment Year</option>
                        @foreach(range(date('Y'), date('Y')-29) as $year)
                            <option value="{{ $year }}" @if(old('establishment_year', $onboarding->establishment_year ?? '') == $year) selected @endif>{{ $year }}</option>
                        @endforeach
                    </select>
                    @error('establishment_year')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block font-semibold">Business Registered Mobile Number <span class="text-red-600">*</span></label>
                    <input name="business_mobile" value="{{ old('business_mobile', $onboarding->business_mobile ?? '') }}" class="border p-2 rounded w-full" />
                    @error('business_mobile')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block font-semibold">Business Registered Email <span class="text-red-600">*</span></label>
                    <input type="email" name="business_email" value="{{ old('business_email', $onboarding->business_email ?? '') }}" class="border p-2 rounded w-full" />
                    @error('business_email')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block font-semibold">Business PAN <span class="text-red-600">*</span></label>
                    <input name="business_pan" value="{{ old('business_pan', $onboarding->business_pan ?? '') }}" class="border p-2 rounded w-full" />
                    @error('business_pan')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                @if(in_array($entity, ['public', 'private']))
                    <div>
                        <label class="block font-semibold">Business Registration Number (CIN) <span class="text-red-600">*</span></label>
                        <input name="business_cin" value="{{ old('business_cin', $onboarding->business_cin ?? '') }}" class="border p-2 rounded w-full" />
                        @error('business_cin')<p class="text-red-500">{{ $message }}</p>@enderror
                    </div>
                @endif
                @if($entity == 'partnership')
                    <div>
                        <label class="block font-semibold">Partnership Deed Number <span class="text-red-600">*</span></label>
                        <input name="partnership_deed_number" value="{{ old('partnership_deed_number', $onboarding->partnership_deed_number ?? '') }}" class="border p-2 rounded w-full" />
                        @error('partnership_deed_number')<p class="text-red-500">{{ $message }}</p>@enderror
                    </div>
                @endif
                @if($entity == 'sole')
                    <div>
                        <label class="block font-semibold">Shop Act Number</label>
                        <input name="shop_act_number" value="{{ old('shop_act_number', $onboarding->shop_act_number ?? '') }}" class="border p-2 rounded w-full" />
                        @error('shop_act_number')<p class="text-red-500">{{ $message }}</p>@enderror
                    </div>
                @endif
                
                 <div>
                <label class="block font-semibold">Turnover Financial Year <span class="text-red-600">*</span></label>
                <select name="turnover_financial_year" class="border p-2 rounded w-full">
                    <option value="">Select Turnover Financial Year</option>
                    @foreach(range(date('Y'), date('Y')-5) as $year)
                        @php $fy = ($year-1).'-'.$year; @endphp
                        <option value="{{ $fy }}" @if(old('turnover_financial_year', $onboarding->turnover_financial_year ?? '') == $fy) selected @endif>{{ $fy }}</option>
                    @endforeach
                </select>
                @error('turnover_financial_year')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>
 <div>
                <label class="block font-semibold">Turnover Amount <span class="text-red-600">*</span></label>
                <input name="turnover_amount" value="{{ old('turnover_amount', $onboarding->turnover_amount ?? '') }}" class="border p-2 rounded w-full" />
                @error('turnover_amount')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

                <div>
                    <label class="block font-semibold">GSTIN <span class="text-red-600">*</span></label>
                    <input name="gstin" value="{{ old('gstin', $onboarding->gstin ?? '') }}" class="border p-2 rounded w-full" />
                    @error('gstin')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>

                {{-- The new dropdowns --}}
                <div class="col-span-1">
                    <label class="block font-semibold">Nature of Business <span class="text-red-600">*</span></label>
                    <select id="nature_of_business" name="nature_of_business" class="border p-2 rounded w-full" onchange="handleNatureChange()" required>
                        <option value="">-- Select --</option>
                        @foreach ($businessData as $key => $value)
                            <option value="{{ $key }}" {{ old('nature_of_business', $onboarding->nature_of_business ?? '') == $key ? 'selected' : '' }}>
                                {{ ucfirst($key) }}
                            </option>
                        @endforeach
                    </select>
                    @error('nature_of_business')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>

                <div class="col-span-2 hidden" id="subcategoryDropdownContainer">
                    <label class="block font-semibold">MCC <span class="text-red-600">*</span></label>
                    <select id="subcategory" name="mcc" class="border p-2 rounded w-full">
                        {{-- Options will be loaded dynamically here --}}
                    </select>
                    @error('mcc')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
                {{-- End of new dropdowns --}}

            </div>

            <div class="mt-6 flex justify-between items-center">
                <a href="{{ route('onboarding.step', 1) }}" class="bg-gray-200 px-4 py-2 rounded">Previous</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Next</button>
            </div>
        </form>
    </div>

    <script>
        const businessData = @json($businessData);

        function handleNatureChange() {
            const nature_of_business = document.getElementById("nature_of_business").value;
            const dropdownContainer = document.getElementById("subcategoryDropdownContainer");
            const subcategory = document.getElementById("subcategory");

            // Clear previous options and hide container
            subcategory.innerHTML = "<option value=\"\">-- Select --</option>";
            dropdownContainer.classList.add("hidden");

            // Show the subcategory dropdown if a category is selected
            if (businessData[nature_of_business] && nature_of_business !== "business" && nature_of_business !== "all") {
                const options = businessData[nature_of_business];
                options.forEach(item => {
                    const opt = document.createElement("option");
                    opt.value = item;
                    opt.textContent = item;
                    subcategory.appendChild(opt);
                });
                dropdownContainer.classList.remove("hidden");
            }
        }

        // Initial call to set the correct state on page load
        document.addEventListener('DOMContentLoaded', handleNatureChange);
    </script>
@endsection
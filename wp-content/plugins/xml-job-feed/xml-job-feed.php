<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://kespoke.co.uk
 * @since             1.0.0
 * @package           Xml_Job_Feed
 *
 * @wordpress-plugin
 * Plugin Name:       XML Job Feed
 * Plugin URI:        https://kespoke.co.uk
 * Description:       Generate XML Job feeds suitable for LinkedIn and Indeed
 * Version:           1.0.0
 * Author:            Kespoke
 * Author URI:        https://kespoke.co.uk
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       xml-job-feed
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define('XML_JOB_FEED_VERSION', '1.0.0');

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-xml-job-feed-activator.php
 */
function activate_xml_job_feed()
{
    require_once plugin_dir_path(__FILE__) . 'includes/class-xml-job-feed-activator.php';
    Xml_Job_Feed_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-xml-job-feed-deactivator.php
 */
function deactivate_xml_job_feed()
{
    require_once plugin_dir_path(__FILE__) . 'includes/class-xml-job-feed-deactivator.php';
    Xml_Job_Feed_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_xml_job_feed');
register_deactivation_hook(__FILE__, 'deactivate_xml_job_feed');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-xml-job-feed.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_xml_job_feed()
{
    $plugin = new Xml_Job_Feed();
    $plugin->run();
}

run_xml_job_feed();

// Function to recursively add array elements to XML
function arrayToXml($data, &$parent, $allcData = false)
{
    global $dom;
    foreach ($data as $key => $value) {
        if (is_array($value)) {
            if ($key === 'jobs') {
                foreach ($value as $jobData) {
                    $job = $dom->createElement('job');
                    arrayToXml($jobData, $job, $allcData);
                    $parent->appendChild($job);
                }
            } else {
                $subnode = $dom->createElement($key);
                arrayToXml($value, $subnode, $allcData);
                $parent->appendChild($subnode);
            }
        } else {
            // No escaping for values containing HTML tags
            if (strip_tags($value) === $value && !$allcData) {
                $node = $dom->createElement($key, htmlspecialchars($value));
            } else {
                $node = $dom->createElement($key);
                $cdata = $dom->createCDATASection($value);
                $node->appendChild($cdata);
            }
            $parent->appendChild($node);
        }
    }
}

function format_date($inputDate) {
// Create a DateTime object from the input date
    $dateTime = new DateTime($inputDate);

// Convert the DateTime object to the desired format
    $outputFormat = 'Y-m-d\TH:i:s\Z';
    $outputDate = $dateTime->format($outputFormat);

    return $outputDate; // Output: '2023-06-26T15:03:55Z'
}

function cityToState($city) {

    $data = ["Aberdare"=> "Mid Glamorgan", "Aberdeen"=> "Aberdeenshire", "Aberdovey"=> "Gwynedd", "Abergavenny"=> "Gwent", "Abergele"=> "Clwyd", "Abertillery"=> "Gwent", "Aberystwyth"=> "Dyfed", "Abingdon"=> "Oxfordshire", "Accrington"=> "Lancashire", "Airdrie"=> "Lanarkshire", "Alcester"=> "Warwickshire", "Aldeburgh"=> "Suffolk", "Alderley Edge"=> "Cheshire", "Aldershot"=> "Hampshire", "Alfreton"=> "Derbyshire", "Alness"=> "Ross-shire", "Alnwick"=> "Northumberland", "Alresford"=> "Hampshire", "Alston"=> "Cumbria", "Alton"=> "Hampshire", "Altrincham"=> "Cheshire", "Ambleside"=> "Cumbria", "Amersham"=> "Buckinghamshire", "Amesbury"=> "Wiltshire", "Ammanford"=> "Carmarthenshire", "Andover"=> "Hampshire", "Anstruther"=> "Fife", "Antrim"=> "Co Antrim", "Appleby-in-Westmorland"=> "Cumbria", "Arbroath"=> "Angus", "Ardrossan"=> "Ayrshire", "Armagh"=> "Co Armagh", "Arthog"=> "Gwynedd", "Arundel"=> "West Sussex", "Ascot"=> "Berkshire", "Ashbourne"=> "Derbyshire", "Ashburton"=> "Devon", "Ashford"=> "Middlesex", "Ashington"=> "Northumberland", "Ashtead"=> "Surrey", "Ashton-under-Lyne"=> "Greater Manchester", "Attleborough"=> "Norfolk", "Aviemore"=> "Inverness-shire", "Axminster"=> "Devon", "Aylesbury"=> "Buckinghamshire", "Ayr"=> "Ayrshire", "Bala"=> "Gwynedd", "Baldock"=> "Hertfordshire", "Ballachulish"=> "Argyll", "Ballycastle"=> "Co Antrim", "Ballyclare"=> "Co Antrim", "Ballymena"=> "Co Antrim", "Ballymoney"=> "Co Antrim", "Bamburgh"=> "Northumberland", "Bamstaple"=> "Devon", "Banbridge"=> "Co Down", "Banbury"=> "Oxfordshire", "Banchory"=> "Kincardineshire", "Banff"=> "Aberdeenshire", "Bangor"=> "Gwynedd", "Banstead"=> "Surrey", "Barking"=> "Essex", "Barmouth"=> "Gwynedd", "Barnard Castle"=> "Co Durham", "Barnet"=> "Hertfordshire", "Barnsley"=> "South Yorkshire", "Barnstaple"=> "Devon", "Barry"=> "South Glamorgan", "Barrow-in Furness"=> "Cumbria", "Barton-upon-Humber"=> "South Humberside", "Basildon"=> "Essex", "Basingstoke"=> "Hampshire", "Bath"=> "Avon", "Bathgate"=> "West Lothian", "Battle"=> "East Sussex", "Beaumaris"=> "Gwynedd", "Beccles"=> "Suffolk", "Beckenham"=> "Kent", "Bedale"=> "North Yorkshire", "Bedford"=> "Bedfordshire", "Belfast"=> "Belfast", "Belvedere"=> "Kent", "Benneet"=> "Essex", "Berkhamsted"=> "Hertfordshire", "Berwick-on-Tweed"=> "Northumberland", "Betws-y-Coed"=> "Conwy", "Beverley"=> "North Humberside", "Bewdley"=> "Worcestershire", "Bexhill-on-Sea"=> "East Sussex", "Bicester"=> "Oxfordshire", "Bideford"=> "Devon", "Biggar"=> "Lanarkshire", "Biggleswade"=> "Bedfordshire", "Billericay"=> "Essex", "Billingshurst"=> "West Sussex", "Bingley"=> "West Yorkshire", "Birkenhead"=> "Merseyside", "Birmingham"=> "West Midlands", "Bishop Auckland"=> "Co Durham", "Bishops Castle"=> "Shropshire", "Bishop's Stortford"=> "Hertfordshire", "Bishops Waltham"=> "Hampshire", "Blackburn"=> "Lancashire", "Blackpool"=> "Lancashire", "Blaenau Ffestiniog"=> "Gwynedd", "Blairgowrie"=> "Perthshire", "Blandford Forum"=> "Dorset", "Blaydon-on-Tyne"=> "Tyne and Wear", "Bodmin"=> "Cornwall", "Bognor Regis"=> "West Sussex", "Boldon Colliery"=> "Tyne and Wear", "Bolton"=> "Lancashire", "Bonnyrigg"=> "Midlothian", "Bootle"=> "Merseyside", "Bordon"=> "Hampshire", "Borehamwood"=> "Hertfordshire", "Boston"=> "Lincolnshire", "Botness"=> "West Lothian", "Bourne"=> "Lincolnshire", "Bournemouth"=> "Dorset", "Brackley"=> "Northamptonshire", "Bracknell"=> "Berkshire", "Bradford"=> "West Yorkshire", "Braintree"=> "Essex", "Brampton"=> "Cumbria", "Braunton"=> "Devon", "Brecon"=> "Powys", "Brentford"=> "Middlesex", "Brentwood"=> "Essex", "Bridgend"=> "Mid Glamorgan", "Bridgnorth"=> "Shropshire", "Bridgwater"=> "Somerset", "Bridlington"=> "North Humberside", "Bridport"=> "Dorset", "Brigg"=> "Lincolnshire", "Brighouse"=> "West Yorkshire", "Brighton"=> "East Sussex", "Bristol"=> "Avon", "Brixham"=> "Devon", "Broadford"=> "Isle of Skye", "Broadstairs"=> "Kent", "Broadway"=> "Hereford and Worcester", "Brockenhurst"=> "Hampshire", "Brodick"=> "Isle of Arran", "Bromley"=> "Kent", "Bromsgrove"=> "Hereford and Worcester", "Brooke"=> "Norfolk", "Broxburn"=> "West Lothian", "Buckfastleigh"=> "Devon", "Buckhurst Hill"=> "Essex", "Buckie"=> "Banffshire", "Buckingham"=> "Buckinghamshire", "Bude"=> "Cornwall", "Budleigh Salterton"=> "Devon", "Builth Wells"=> "Powys", "Bunessan"=> "Isle of Mull", "Bungay"=> "Suffolk", "Burgess Hill"=> "West Sussex", "Burnham-on-Sea"=> "Somerset", "Burnley"=> "Lancashire", "Burton-on-Trent"=> "Staffordshire", "Bury"=> "Lancashire", "Bury St Edmunds"=> "Suffolk", "Bushmills"=> "Co Antrim", "Buxton"=> "Derbyshire", "Caernarvon"=> "Gwynedd", "Caerphilly"=> "Mid Glamorgan", "Calne"=> "Wiltshire", "Camberley"=> "Surrey", "Cambridge"=> "Cambridgeshire", "Camelford"=> "Cornwall", "Campbeltown"=> "Argyll", "Cannock"=> "Staffordshire", "Canterbury"=> "Kent", "Cardiff"=> "South Glamorgan", "Cardigan"=> "Dyfed", "Carlisle"=> "Cumbria", "Carloway"=> "Isle of Lewis", "Carluke"=> "Lanarkshire", "Carmarthen"=> "Dyfed", "Carnforth"=> "Lancashire", "Carrickfergus"=> "Co Antrim", "Carshalton"=> "Surrey", "Castle Douglas"=> "Kirkcudbrightshire", "Castlederg"=> "Co Tyrone", "Castletown"=> "Isle of Man", "Castlewellan"=> "Co Down", "Caterham"=> "Surrey", "Cemmaes Bay"=> "Gwynedd", "Cemmaes Road"=> "Gwynedd", "Cerne Abbas"=> "Dorset", "Chard"=> "Somerset", "Chatham"=> "Kent", "Chatteris"=> "Cambridgeshire", "Cheadle"=> "Cheshire", "Cheam"=> "Surrey", "Cheddar"=> "Somerset", "Chelmsford"=> "Essex", "Cheltenham"=> "Gloucestershire", "Chepstow"=> "Gwent", "Chertsey"=> "Surrey", "Chesham"=> "Buckinghamshire", "Chester"=> "Cheshire", "Chester-le-Street"=> "Co Durham", "Chesterfield"=> "Derbyshire", "Chichester"=> "West Sussex", "Chippenham"=> "Wiltshire", "Chipping Norton"=> "Oxfordshire", "Chipping Sodbury"=> "Gloucestershire", "Chorley"=> "Lancashire", "Christchurch"=> "Dorset", "Church Stretton"=> "Shropshire", "Cinderford"=> "Gloucestershne", "Cirencester"=> "Gloucestershire", "Clacton-on-Sea"=> "Essex", "Cleethorpes"=> "South Humberside", "Clevedon"=> "Avon", "Clitheroe"=> "Lancashire", "Clogher"=> "Co Tyrone", "Clopton"=> "Northamptonshire", "Coalville"=> "Leicestershire", "Coatbridge"=> "Lanarkshire", "Cobham"=> "Surrey", "Cockermouth"=> "Cumbria", "Colchester"=> "Essex", "Coleshill"=> "Warwickshire", "Coleraine"=> "Co Londonderry", "Colwyn Bay"=> "Clwyd", "Congleton"=> "Cheshire", "Coniston"=> "Cumbria", "Consett"=> "Co Durham", "Conwy"=> "Gwynedd", "Cookstown"=> "Co Tyrone", "Coppull"=> "Lancashire", "Corbridge"=> "Northumberland", "Corby"=> "Northamptonshire", "Corwen"=> "Clwyd", "Coulsdon"=> "Surrey", "Coventry"=> "West Midlands", "Craigavon"=> "Co Armagh", "Cramlington"=> "Northumberland", "Cranbrook"=> "Kent", "Cranleigh"=> "Surrey", "Craven Arms"=> "Shropshire", "Crawley"=> "West Sussex", "Crediton"=> "Devon", "Crewe"=> "Cheshire", "Crieff"=> "Perthshire", "Cromer"=> "Norfolk", "Crowborough"=> "East Sussex", "Croy"=> "Inverness-shire", "Croydon"=> "Surrey", "Crumlin"=> "Co Antrim", "Cullompton"=> "Devon", "Cumnock"=> "East Ayrshire", "Cupar"=> "Fife", "Cwmbran"=> "Gwent", "Dagenham"=> "Essex", "Dalbeattie"=> "Kirkcudbrightshire", "Dalmally"=> "Argyll", "Dalry"=> "Ayrshire", "Darlington"=> "Co Durham", "Dartford"=> "Kent", "Darvel"=> "Ayrshire", "Daventry"=> "Northamptonshire", "Deal"=> "Kent", "Deeside"=> "Clwyd", "Derby"=> "Derbyshire", "Dereham"=> "Norfolk", "Devizes"=> "Wiltshire", "Dewsbury"=> "West Yorkshire", "Didcot"=> "Oxfordshire", "Dinas Powis"=> "South Glamorgan", "Dingwall"=> "Ross-shire", "Diss"=> "Norfolk", "Dolgellau"=> "Gwynedd", "Doncaster"=> "South Yorkshire", "Dorchester"=> "Dorset", "Dorking"=> "Surrey", "Dornoch"=> "Sutherland", "Douglas"=> "Isle of Man", "Dover"=> "Kent", "Downham Market"=> "Norfolk", "Downpatrick"=> "Co Down", "Driffield"=> "North Humberside", "Droitwich"=> "Hereford and Worcester", "Dromore"=> "Co Down", "Dudley"=> "West Midlands", "Dulverton"=> "Somerset", "Dumbarton"=> "Dunbartonshire", "Dumfries"=> "Dumfriesshire", "Dunbar"=> "East Lothian", "Dunblane"=> "Perthshire", "Dundee"=> "Angus", "Dunfermline"=> "Fife", "Dungannon"=> "Co Tyrone", "Dunkeld"=> "Perthshire", "Dunmow"=> "Essex", "Dunmurry"=> "Belfast", "Dunoon"=> "Argyll", "Duns"=> "Berwickshire", "Dunstable"=> "Bedfordshire", "Durham"=> "Co Durham", "Dursley"=> "Gloucestershire", "Easingwold"=> "North Yorkshire", "East Grinstead"=> "West Sussex", "East Kilbride"=> "South Lanarkshire", "East Molesey"=> "Surrey", "Eastbourne"=> "East Sussex", "Eastleigh"=> "Hampshire", "Ebbsfleet"=> "Kent", "Ebbw Vale"=> "Gwent", "Edenbridge"=> "Kent", "Edgware"=> "Middlesex", "Edinburgh"=> "Edinburgh", "Egham"=> "Surrey", "Elgin"=> "Morayshire", "Ellesmere Port"=> "Cheshire", "Ellon"=> "Aberdeenshire", "Ely"=> "Cambridgeshire", "Emsworth"=> "Hampshire", "Enfeld"=> "Middlesex", "Enniskillen"=> "Co Fermanagh", "Epping"=> "Essex", "Epsom"=> "Surrey", "Erith"=> "Kent", "Esher"=> "Surrey", "Evesham"=> "Worcestershire", "Exeter"=> "Devon", "Exmouth"=> "Devon", "Fakenham"=> "Norfolk", "Falkirk"=> "Stirlingshire", "Falmouth"=> "Cornwall", "Fareham"=> "Hampshire", "Faringdon"=> "Oxfordshire", "Farnborough"=> "Hampshire", "Farnham"=> "Surrey", "Felixstowe"=> "Suffolk", "Fishguard"=> "Dyfed", "Fivemiletown"=> "Co Tyrone", "Fleet"=> "Hampshire", "Fleetwood"=> "Lancashire", "Flint"=> "Clwyd", "Folkestone"=> "Kent", "Forfar"=> "Angus", "Fort William"=> "Inverness-shire", "Fortrose"=> "Ross-shire", "Fowey"=> "Cornwall", "Fraserburgh"=> "Aberdeenshire", "Freshwater"=> "Isle of Wight", "Frinton-on-Sea"=> "Essex", "Frome"=> "Somerset", "Gainsborough"=> "Lincolnshire", "Gairloch"=> "Ross-shire", "Galasheils"=> "Selkirkshire", "Garstang"=> "Lancashire", "Gateshead"=> "Tyne and Wear", "Gerrards Cross"=> "Buckinghamshire", "Gillingham"=> "Kent", "Girvan"=> "South Ayrshire", "Glamorgan"=> "Rotherham", "Glasgow"=> "Glasgow", "Glastonbury"=> "Somerset", "Glenrothes"=> "Fife", "Glossop"=> "Derbyshire", "Gloucester"=> "Gloucestershire", "Godalming"=> "Surrey", "Godstone"=> "Surrey", "Goole"=> "East Riding of Yorkshire", "Gosforth"=> "Cumbria", "Gosport"=> "Hampshire", "Grange-over-Sands"=> "Cumbria", "Grangemouth"=> "Midlothian", "Grantham"=> "Lincolnshire", "Gravesend"=> "Kent", "Grays Thurrock"=> "Essex", "Great Dunmow"=> "Essex", "Great Missenden"=> "Buckinghamshire", "Great Yarmouth"=> "Norfolk", "Greenford"=> "Middlesex", "Greenock"=> "Renfrewshire", "Gretna"=> "Dumfriesshire", "Grimsby"=> "South Humberside", "Guernsey"=> "Channel Islands", "Guildford"=> "Surrey", "Guisborough"=> "North Yorkshire", "Guiseley"=> "West Yorkshire", "Gullane"=> "East Lothian", "Hamilton"=> "Lanark shire", "Haddington"=> "East Lothian", "Hailsham"=> "East Sussex", "Halesowen"=> "West Midlands", "Halifax"=> "West Yorkshire", "Halstead"=> "Essex", "Haltwhistle"=> "Northumberland", "Hampton"=> "Middlesex", "Harlow"=> "Essex", "Harpenden"=> "Hertfordshire", "Harrogate"=> "North Yorkshire", "Harrow"=> "Middlesex", "Hartlepool"=> "Cleveland", "Harwich"=> "Essex", "Haslemere"=> "Surrey", "Hassocks"=> "West Sussex", "Hastings"=> "East Sussex", "Hatfield"=> "Hertfordshire", "Hathersage"=> "Derbyshire", "Havant"=> "Hampshire", "Haverfordwest"=> "Pembrokeshire", "Haverhill"=> "Suffolk", "Hawick"=> "Roxburghshire", "Hawkshead"=> "Cumbria", "Hay-on-Wye"=> "Powys", "Hayes"=> "Middlesex", "Hayling Island"=> "Hampshire", "Haywards Heath"=> "West Sussex", "Heanor"=> "Derbyshire", "Heathfield"=> "East Sussex", "Helensburgh"=> "Dunbartonshire", "Helmsley"=> "North Yorkshire", "Helston"=> "Cornwall", "Hemel Hempstead"=> "Hertfordshire", "Henfield"=> "West Sussex", "Henley-on-Thames"=> "Oxfordshire", "Hereford"=> "Hereford and Worcester", "Herne Bay"=> "Kent", "Hertford"=> "Hertfordshire", "Hessle"=> "North Humberside", "Hexham"=> "Northumberland", "Heywood"=> "Lancashire", "High Wycombe"=> "Buckinghamshire", "Highbridge"=> "Somerset", "Hillsborough"=> "Co Down", "Hinckley"=> "Leicestershire", "Hindhead"=> "Surrey", "Hitchin"=> "Hertfordshire", "Hockley"=> "Essex", "Hoddesdon"=> "Hertfordshire", "Holbeach"=> "Lincolnshire", "Holmes Chapel"=> "Cheshire", "Holsworthy"=> "Devon", "Holt"=> "Norfolk", "Holyhead"=> "Gwynedd", "Holywood"=> "Co Down", "Honington"=> "Lincolnshire", "Honiton"=> "Devon", "Hook"=> "Hampshire", "Horley"=> "Surrey", "Hornby"=> "Lancashire", "Hornchurch"=> "Essex", "Hornsea"=> "East Riding of Yorkshire", "Horsham"=> "West Sussex", "Houghton le Spring"=> "Tyne and Wear", "Hounslow"=> "Middlesex", "Hove"=> "East Sussex", "Huddersfield"=> "West Yorkshire", "Hull"=> "North Humberside", "Hungerford"=> "Berkshire", "Hunstanton"=> "Norfolk", "Huntingdon"=> "Cambridgeshire", "Huntly"=> "Aberdeenshire", "Hyde"=> "Cheshire", "Hythe"=> "Kent", "Ilford"=> "Essex", "Ilfracombe"=> "Devon", "Ilkeston"=> "Derbyshire", "Ilkley"=> "West Yorkshire", "Immingham"=> "South Humberside", "Ingatestone"=> "Essex", "Insch"=> "Aberdeenshire", "Inveraray"=> "Argyll", "Inverness"=> "Inverness-shire", "Inverurie"=> "Aberdeenshire", "Iona"=> "Isle of Iona", "Ipstones"=> "Staffordshire", "Ipswich"=> "Suffolk", "Ironbridge"=> "Shropshire", "Isle of Wight"=> "Isle of Wight", "Isleworth"=> "Middlesex", "Jersey"=> "Channel Islands", "Johnstone"=> "Renfrewshire", "Keighley"=> "West Yorkshire", "Kelso"=> "Roxburghshire", "Kendal"=> "Cumbria", "Kenilworth"=> "Warwickshire", "Keswick"=> "Cumbria", "Kettering"=> "Northamptonshire", "Kidderminster"=> "Hereford and Worcester", "Kilbirnie"=> "Ayrshire", "Killin"=> "Perthshire", "Killingholme"=> "Lincolnshire", "Kilmacolm"=> "Renfrewshire", "Kilmarnock"=> "Ayrshire", "King's Lynn"=> "Norfolk", "Kings Langley"=> "Hertfordshire", "Kingsbridge"=> "Devon", "Kingston upon Thames"=> "Surrey", "Kingswinford"=> "West Midlands", "Kington"=> "Herefordshire", "Kingussie"=> "Inverness-shire", "Kirkby Stephen"=> "Cumbria", "Kirkcaldy"=> "Fife", "Kirkwhelpington"=> "Northumberland", "Kirriemuir"=> "Angus", "Knighton"=> "Powys", "Knutsford"=> "Cheshire", "Kyle"=> "Ross-shire", "Kyleakin"=> "Isle of Skye", "Laindon"=> "Essex", "Lairg"=> "Sutherland", "Lampeter"=> "Ceredigion", "Lanark"=> "Lanarkshire", "Lancaster"=> "Lancashire", "Lancing"=> "West Sussex", "Lapworth"=> "Warwickshire", "Larbert"=> "Stirlingshire", "Latheron"=> "Caithness", "Launceston"=> "Cornwall", "Leamington Spa"=> "Warwickshire", "Leatherhead"=> "Surrey", "Ledbury"=> "Hereford and Worcester", "Leeds"=> "West Yorkshire", "Leicester"=> "Leicestershire", "Leigh"=> "Lancashire", "Leigh-on-Sea"=> "Essex", "Leighton Buzzard"=> "Bedfordshire", "Leiston"=> "Suffolk", "Leominster"=> "Hereford and Worcester", "Lerwick"=> "Isle of Shetland", "Letchworth"=> "Hertfordshire", "Lewes"=> "East Sussex", "Leyburn"=> "North Yorkshire", "Leyland"=> "Lancashire", "Lichfield"=> "Staffordshire", "Lightwater"=> "Surrey", "Limavady"=> "Co Londonderry", "Lincoln"=> "Lincolnshire", "Lingfield"=> "Surrey", "Liphook"=> "Hampshire", "Lisburn"=> "Co Antrim", "Liskeard"=> "Cornwall", "Liss"=> "Hampshire", "Littleborough"=> "Lancashire", "Littlehampton"=> "West Sussex", "Liverpool"=> "Merseyside", "Livingston"=> "West Lothian", "Llanarth"=> "Ceredigion", "Llanbedr"=> "Gwynedd", "Llandeilo"=> "Carmarthenshire", "Llandovery"=> "Carmarthenshire", "Llandrindod Wells"=> "Powys", "Llandudno"=> "Gwynedd", "Llandysul"=> "Dyfed", "Llanelli"=> "Dyfed", "Llangollen"=> "Clwyd", "Llanidloes"=> "Powys", "Llanon"=> "Ceredigion", "Llanrwst"=> "Gwynedd", "Llantwit"=> "South Glamorgan", "Llanwrda"=> "Dyfed", "Llanwrtyd Wells"=> "Powys", "Loanhead"=> "Midlothian", "Lochboisdale"=> "Isle of Uist", "Lochcarron"=> "Ross-shire", "Lochgilphead"=> "Argyll", "Lochwinnoch"=> "Renfrewshire", "Lockerbie"=> "Dumfriesshire", "London"=> "London", "Londonderry"=> "Co Londonderry", "Loughborough"=> "Leicestershire", "Loughton"=> "Essex", "Louth"=> "Lincolnshire", "Lowestoft"=> "Suffolk", "Ludlow"=> "Shropshire", "Lurgan"=> "Co Antrim", "Luton"=> "Bedfordshire", "Lutterworth"=> "Leicestershire", "Lydney"=> "Gloucestershire", "Lymington"=> "Hampshire", "Lyndhurst"=> "Hampshire", "Lynton"=> "Devon", "Lytham StAnnes"=> "Lancashire", "Macclesfield"=> "Cheshire", "Machynlleth"=> "Powys", "Madingley"=> "Cambridgeshire", "Maesteg"=> "Mid Glamorgan", "Magharafelt"=> "Co Londonderry", "Maidenhead"=> "Berkshire", "Maidstone"=> "Kent", "Maldon"=> "Essex", "Malmesbury"=> "Wiltshire", "Malpas"=> "Cheshire", "Malton"=> "North Yorkshire", "Malvern"=> "Hereford and Worcester", "Manchester"=> "Greater Manchester", "Mansfield"=> "Nottinghamshire", "March"=> "Cambridgeshire", "Margate"=> "Kent", "Market Drayton"=> "Shropshire", "Market Harborough"=> "Leicestershire", "Market Rasen"=> "Lincolnshire", "Market Weighton"=> "East Riding of Yorkshire", "Marlborough"=> "Wiltshire", "Marlow"=> "Buckinghamshire", "Martin"=> "Lincolnshire", "Maryport"=> "Cumbria", "Matlock"=> "Derbyshire", "Maud"=> "Aberdeenshire", "Medway"=> "Kent", "Meifod"=> "Powys", "Melksham"=> "Wiltshire", "Melton Mowbray"=> "Leicestershire", "Mere"=> "Wiltshire", "Meriden"=> "West Midlands", "Merthyr Tydfil"=> "Mid Glamorgan", "Mexborough"=> "South Yorkshire", "Middlesbrough"=> "Cleveland", "Middlewich"=> "Cheshire", "Midhurst"=> "West Sussex", "Mildenhall"=> "Suffolk", "Milford Haven"=> "Pembrokeshire", "Milton Keynes"=> "Buckinghamshire", "Minehead"=> "Somerset", "Mirfield"=> "West Yorkshire", "Mitcham"=> "Surrey", "Mitcheldean"=> "Gloucestershire", "Mold"=> "Clwyd", "Monmouth"=> "Gwent", "Montgomery"=> "Powys", "Montrose"=> "Angus", "Morden"=> "Surrey", "Morecambe"=> "Lancashire", "Moretonhampstead"=> "Devon", "Morpeth"=> "Northumberiand", "Moscow"=> "East Ayrshire", "Motherwell"=> "Lanarkshire", "Musselburgh"=> "Midlothian", "Nailsea"=> "Avon", "Nairn"=> "Inverness-shire", "Nantwich"=> "Cheshire", "Narberth"=> "Pembrokeshire", "Neath"=> "Neath Port Talbot", "Nefyn"=> "Gwynedd", "Nelson"=> "Lancashire", "Nethy Bridge"=> "Inverness-shire", "New Malden"=> "Surrey", "New Mills"=> "Derbyshire", "Newark"=> "Nottinghamshire", "Newbury"=> "Berkshire", "Newcastle"=> "Tyne and Wear", "Newcastle Emlyn"=> "Dyfed", "Newcastle upon Tyne"=> "Tyne and Wear", "Newcastleton"=> "Roxburghshire", "Newent"=> "Gloucestershire", "Newhaven"=> "East Sussex", "Newmarket"=> "Suffolk", "Newport"=> "Shropshire", "Newport Pagnell"=> "Buckinghamshire", "Newquay"=> "Cornwall", "Newton Abbot"=> "Devon", "Newtown"=> "Powys", "Newtown-le- Willows"=> "Merseyside", "Newtownabbey"=> "Co Antrim", "Newtownards"=> "Co Down", "North Berwick"=> "East Lothian", "North Shields"=> "Tyne and Wear", "North Walsham"=> "Norfolk", "Northallerton"=> "North Yorkshire", "Northampton"=> "Northamptonshire", "Northwich"=> "Cheshire", "Northwood"=> "Middlesex", "Norwich"=> "Norfolk", "Nottingham"=> "Nottinghamshire", "Nottinghamshire"=> "Nottinghamshire", "Nuneaton"=> "Warwickshire", "Oakham"=> "Leicestershire", "Oban"=> "Argyll", "Okehampton"=> "Devon", "Oldham"=> "Lancashire", "Omagh"=> "Co Tyrone", "Ongar"=> "Essex", "Ormskirk"=> "Lancashire", "Orpington"=> "Kent", "Ossett"=> "West Yorkshire", "Oswestry"=> "Shropshire", "Otley"=> "West Yorkshire", "Oxford"=> "Oxfordshire", "Oxted"=> "Surrey", "Paignton"=> "Devon", "Paisley"=> "Renfrewshire", "Pakenham"=> "Suffolk", "Par"=> "Cornwall", "Pembroke"=> "Dyfed", "Penarth"=> "South Glamorgan", "Pencombe"=> "Herefordshire", "Penicuik"=> "Midlothian", "Penmaenmawr"=> "Gwynedd", "Penrhyndeudraeth"=> "Gwynedd", "Penrith"=> "Cumbria", "Penryn"=> "Cornwall", "Penzance"=> "Cornwall", "Pershore"=> "Hereford and Worcester", "Perth"=> "Perthshire", "Peterborough"=> "Cambridgeshire", "Peterhead"=> "Aberdeenshire", "Petersfield"=> "Hampshire", "Petworth"=> "West Sussex", "Pevensey"=> "East Sussex", "Pewsey"=> "Wiltshire", "Pickering"=> "North Yorkshire", "Pinner"=> "Middlesex", "Pitlochry"=> "Perthshire", "Plymouth"=> "Devon", "Pocklington"=> "East Riding of Yorkshire", "Pontefract"=> "West Yorkshire", "Pontyclun"=> "Mid Glamorgan", "Pontypool"=> "Torfaen", "Pontypridd"=> "Mid Glamorgan", "Poole"=> "Dorset", "Pooley Bridge"=> "Cumbria", "Port Isaac"=> "Cornwall", "Port Talbot"=> "West Glamorgan", "Porthcawl"=> "Mid Glamorgan", "Porthmadog"=> "Gwynedd", "Portree"=> "Isle of Skye", "Portrush"=> "Co Antrim", "Portsmouth"=> "Hampshire", "Potters Bar"=> "Hertfordshire", "Poulton-le-Fylde"=> "Lancashire", "Prescot"=> "Merseyside", "Prestatyn"=> "Clwyd", "Preston"=> "Lancashire", "Prestwick"=> "Ayrshire", "Princes Risborough"=> "Buckinghamshire", "Prudhoe"=> "Northumberland", "Pulborough"=> "West Sussex", "Purley"=> "Surrey", "Pwllheli"=> "Gwynedd", "No Entries"=> "&nbsp;", "Radlett"=> "Hertfordshire", "Ramsey"=> "Isle of Man", "Ramsgate"=> "Kent", "Raughton Head"=> "Cumbria", "Rayleigh"=> "Essex", "Reading"=> "Berkshire", "Redcar"=> "Cleveland", "Redditch"=> "Hereford and", "Redhill"=> "Surrey", "Redruth"=> "Cornwall", "Reigate"=> "Surrey", "Retford"=> "Nottmghamshire", "Rhyl"=> "Clwyd", "Richmond"=> "Surrey", "Rickmansworth"=> "Hertfordshire", "Riding Mill"=> "Northumberland", "Ringwood"=> "Hampshire", "Ripley"=> "Derbyshire", "Ripon"=> "North Yorkshire", "Robertsbridge"=> "East Sussex", "Rochdale"=> "Lancashire", "Rochester"=> "Kent", "Rochford"=> "Essex", "Rockbourne"=> "Hampshire", "Romford"=> "Essex", "Romsey"=> "Hampshire", "Ross-on-Wye"=> "Herefordshire", "Rossendale"=> "Lancashire", "Rothbury"=> "Northumberland", "Rotherham"=> "South Yorkshire", "Rothesay"=> "Isle ofBute", "Royston"=> "Hertfordshire", "Rugby"=> "Warwickshire", "Rugeley"=> "Staffordshire", "Ruislip"=> "Middlesex", "Runcorn"=> "Cheshire", "Rushden"=> "Northamptonshire", "Ruthin"=> "Clwyd", "Rye"=> "East Sussex", "Ryton"=> "Tyne and Wear", "Saffron Walden"=> "Essex", "Salford"=> "Lancashire", "Salisbury"=> "Wiltshire", "Saltash"=> "Cornwall", "Saltburn-by-the-Sea"=> "Cleveland", "Saltcoats"=> "Ayrshire", "Sandbach"=> "Cheshire", "Sandhurst"=> "Berkshire", "Sandown"=> "Isle of Wight", "Sandwich"=> "Kent", "Sandy"=> "Bedfordshire", "Sanquhar"=> "Dumfriesshire", "Sawbridgeworth"=> "Hertfordshire", "Saxmundham"=> "Suffolk", "Scarborough"=> "North Yorkshire", "Scarinish"=> "Isle of Tiree", "Scunthorpe"=> "South Humberside", "Seaford"=> "East Sussex", "Seaham"=> "Co Durham", "Seahouses"=> "Northumberland", "Seaton"=> "Devon", "Sedbergh"=> "Cumbria", "Sedgefield"=> "Co Durham", "Selby"=> "North Yorkshire", "Selkirk"=> "Selkirkshire", "Settle"=> "North Yorkshire", "Sevenoaks"=> "Kent", "Shaftesbury"=> "Wiltshire", "Shap"=> "Cumbria", "Shawbost"=> "Isle of Lewis", "Sheffield"=> "South Yorkshire", "Shepperton"=> "Middlesex", "Shepton Mallet"=> "Somerset", "Sherborne"=> "Dorset", "Sheringham"=> "Norfolk", "Shetland"=> "Isle of Shetland", "Shifnal"=> "Shropshire", "Shipley"=> "West Yorkshire", "Shrewsbury"=> "Shropshire", "Sidcup"=> "Kent", "Sidmouth"=> "Devon", "Sittingbourne"=> "Kent", "Skegness"=> "Lincolnshire", "Skelmersdale"=> "Lancashire", "Skipton"=> "North Yorkshire", "Sleaford"=> "Lincolnshire", "Slough"=> "Berkshire", "Solihull"=> "West Midlands", "South Croydon"=> "Surrey", "South Queensferry"=> "West Lothian", "South Molton"=> "Devon", "South Petherton"=> "Somerset", "South Wirral"=> "Merseyside", "Southall"=> "Middlesex", "Southam"=> "Warwickshire", "Southampton"=> "Hampshire", "Southend-on-Sea"=> "Essex", "Southminster"=> "Essex", "Southport"=> "Merseyside", "Southsea"=> "Hampshire", "Southwell"=> "Nottinghamshire", "Sowerby"=> "North Yorkshire", "Spalding"=> "Lincolnshire", "Spilsby"=> "Lincolnshire", "St Albans"=> "Hertfordshire", "St Andrews"=> "Fife", "St Asaph"=> "Clwyd", "St Austell"=> "Cornwall", "St Clears"=> "Carmarthenshire", "St Helens"=> "Merseyside", "St Ives"=> "Cornwall", "St Leonards-on-Sea"=> "East Sussex", "Stafford"=> "Staffordshire", "Staines"=> "Middlesex", "Stamford"=> "Lincolnshire", "Stanford-le-Hope"=> "Essex", "Stanmore"=> "Middlesex", "Stevenage"=> "Hertfordshire", "Stirling"=> "Stirlingshire", "Stockport"=> "Cheshire", "Stocksfield"=> "Northumberland", "Stockton-on-Tees"=> "Cleveland", "Stoke-on-Trent"=> "Staffordshire", "Stone"=> "Staffordshire", "Stonehaven"=> "Kincardineshire", "Stornoway"=> "Isle of Lewis", "Stourbridge"=> "West Midlands", "Stourport-on-Severn"=> "Hereford and Worcester", "Stow-on-the-Wold"=> "Gloucestershire", "Stowmarket"=> "Suffolk", "Stranraer"=> "Wigtownshire", "Stratford-upon-Avon"=> "Warwickshire", "Strathcarron"=> "Ross-shire", "Strathaven"=> "South Lanarkshire", "Strathpeffer"=> "Ross-shire", "Street"=> "Somerset", "Stroud"=> "Gloucestershire", "Sudbury"=> "Suffolk", "Sunbury-on-Thames"=> "Middlesex", "Sunderland"=> "Tyne and Wear", "Surbiton"=> "Surrey", "Sutton"=> "Surrey", "Sutton Coldfield"=> "West Midlands", "Sutton-in-Ashfield"=> "Nottinghamshire", "Swaffham"=> "Norfolk", "Swanage"=> "Dorset", "Swanley"=> "Kent", "Swansea"=> "West Glamorgan", "Swindon"=> "Wiltshire", "Tain"=> "Ross-shire", "Talybont"=> "Gwynedd", "Tamworth"=> "Staffordshire", "Tarbert"=> "Argyll", "Tarporley"=> "Cheshire", "Taunton"=> "Somerset", "Tavistock"=> "Devon", "Teddington"=> "Middlesex", "Teignmouth"=> "Devon", "Telford"=> "Shropshire", "Temple Cloud"=> "Somerset", "Templecombe"=> "Somerset", "Tenby"=> "Dyfed", "Tewkesbury"=> "Gloucestershire", "Thame"=> "Oxfordshire", "Thanet"=> "Kent", "Thatcham"=> "Berkshire", "Thetford"=> "Norfolk", "Thirsk"=> "North Yorkshire", "Thornton Heath"=> "Surrey", "Thurso"=> "Caithness", "Tilbury"=> "Essex", "Tipton"=> "West Midlands", "Tiverton"=> "Devon", "Tonbridge"=> "Kent", "Torquay"=> "Devon", "Torrington"=> "Devon", "Totland Bay"=> "Isle of Wight", "Towcester"=> "Northamptonshire", "Tranent"=> "East Lothian", "Tredegar"=> "Gwent", "Tring"=> "Hertfordshire", "Trowbridge"=> "Wiltshire", "Truro"=> "Cornwall", "Tunbridge Wells"=> "Kent", "Turriff"=> "Aberdeenshire", "Twickenham"=> "Middlesex", "Tywyn"=> "Gwynedd", "Uckfield"=> "East Sussex", "Ulverston"=> "Cumbria", "Umberleigh"=> "Devon", "Uttoxeter"=> "Staffordshire", "Uxbridge"=> "Middlesex", "Ventnor"=> "Isle ofWight", "Wadebridge"=> "Cornwall", "Wakefield"=> "West Yorkshire", "Wallasey"=> "Merseyside", "Wallingford"=> "Oxfordshire", "Wallington"=> "Surrey", "Walsall"=> "West Midlands", "Walsingham"=> "Norfolk", "Waltham Cross"=> "Hertfordshire", "Walton on the Naze"=> "Essex", "Walton-on-Thames"=> "Surrey", "Wantage"=> "Oxfordshire", "Warboys"=> "Cambridgeshire", "Ware"=> "Hertfordshire", "Wareham"=> "Dorset", "Warley"=> "West Midlands", "Warminster"=> "Wiltshire", "Warrington"=> "Cheshire", "Warwick"=> "Warwickshire", "Warwickshire"=> "Warwickshire", "Washington"=> "Tyne and Wear", "Watchet"=> "Somerset", "Watford"=> "Hertfordshire", "Wedmore"=> "Somerset", "Welling"=> "Kent", "Wellingborough"=> "Northamptonshire", "Wells"=> "Somerset", "Wells-next-the-Sea"=> "Norfolk", "Welshpool"=> "Powys", "Welwyn"=> "Hertfordshire", "Welwyn Garden City"=> "Hertfordshire", "Wem"=> "Shropshire", "Wembley"=> "Middlesex", "West Bromwich"=> "West Midlands", "West Byfleet"=> "Surrey", "West Drayton"=> "Middlesex", "West Heslerton"=> "North Yorkshire", "West Kilbride"=> "Ayrshire", "West Linton"=> "Peeblesshire", "West Malling"=> "Kent", "West Wickham"=> "Kent", "Westbury"=> "Wiltshire", "Westcliff-on-Sea"=> "Essex", "Westerham"=> "Kent", "Weston-super-Mare"=> "Avon", "Wetherby"=> "West Yorkshire", "Weybridge"=> "Surrey", "Weymouth"=> "Dorset", "Whatton"=> "Nottinghamshire", "Whitby"=> "North Yorkshire", "Whitchurch"=> "Shropshire", "Whitehaven"=> "Cumbria", "Whitland"=> "Dyfed", "Whitley Bay"=> "Tyne and Wear", "Whitstable"=> "Kent", "Wick"=> "Caithness", "Wickford"=> "Essex", "Wigan"=> "Lancashire", "Wigton"=> "Cumbria", "Wilmslow"=> "Cheshire", "Wimborne"=> "Dorset", "Wincanton"=> "Somerset", "Winchester"=> "Hampshire", "Windermere"=> "Cumbria", "Windsor"=> "Berkshire", "Winscombe"=> "Somerset", "Wirral"=> "Merseyside", "Wisbech"=> "Cambridgeshire", "Wishaw"=> "Lanarkshire", "Witham"=> "Essex", "Witney"=> "Oxfordshire", "Woking"=> "Surrey", "Wokingham"=> "Berkshire", "Wolverhampton"=> "West Midlands", "Woodford Green"=> "Essex", "Worcester"=> "Hereford and Worcester", "Workington"=> "Cumbria", "Worksop"=> "Nottinghamshire", "Wormbridge"=> "Herefordshire", "Worthing"=> "West Sussex", "Wotton-under-Edge"=> "Gloucestershire", "Wrexham"=> "Clwyd", "Wymondham"=> "Norfolk", "Yateley"=> "Surrey", "Yelverton"=> "Devon", "Yeovil"=> "Somerset", "York"=> "North Yorkshire"];

    if(isset($data[$city])) {
        return $data[$city];
    }

    return false;

}

function generate_xml_file()
{
    generate_indeed_xml_file();
}

function generate_indeed_xml_file()
{
    // Sample PHP array
    $data = [
        'source' => [
            'lastBuildDate' => date("Y-m-d\TH:i:s\Z"),
            'jobs' => [],
        ]
    ];

//pull jobs from wp
    $args = array(
        'post_type' => 'indeed-job',
        'posts_per_page' => -1,
    );
    $jobs = get_posts($args);

//loop through jobs and add to array
    foreach ($jobs as $job) {
        //get 'location' taxonomies for job
        $locations = get_the_terms($job->ID, 'location');
        if ($locations) {
            foreach ($locations as $location) {

                $job_benefits = get_field('job_benefits', $job->ID);
                $job_details = get_field('job_details', $job->ID);

                $description = $job->post_content;

                if ($job_details) {
                    $description .= '<h2 class="h3">Job Details</h2><br/>' . $job_details;
                }

                if ($job_benefits) {
                    $description .= '<h2 class="h3">Job Benefits</h2><br/>' . $job_benefits;
                }

                // check if the flexible content field has rows of data
                                if (have_rows('content', $job->ID)) :

                                    ob_start();

                                    $blockID = 0;
                                    $prevParents = array();

                                    // loop through the rows of data
                                    while (have_rows('content', $job->ID)) : the_row();

                                    $blockID++;
                                    ?>
                                        <?php
                                        $title = get_sub_field('title');
                                        $text = get_sub_field('text');
                                        $image = get_sub_field('image');
                                        ?>
                                        <section class="full-width-block my-5">
                                            <div class="image-wrap">
                                                <?php
                                                if ($title && $text) {
                                                    $img_class = 'img-fluid mb-3';
                                                } else {
                                                    $img_class = 'img-fluid';
                                                }
                                                $size = 'scheme-hero';
                                                if ($image) {
                                                    echo wp_get_attachment_image($image, $size, '', array('class' => $img_class));
                                                }
                                                ?>
                                            </div>

                                            <?php if ($title) : ?>
                                                <h2 class="mb-3"><?php echo acf_esc_html($title); ?></h2>
                                            <?php endif; ?>

                                            <?php if ($text) : ?>
                                                <?php echo acf_esc_html($text); ?>
                                            <?php endif; ?>

                                        </section>
<?php

                                    endwhile;

                                    $extras = ob_get_contents();
                                    ob_end_clean();
                                    $description .= $extras;

                                endif;

                $address = get_field('location', 'location_' . $location->term_taxonomy_id);
                $taxonomy_names = wp_get_object_terms($job->ID, 'grade',  array("fields" => "names"));
                $url = get_permalink($job->ID);

                $job_url = add_query_arg(
                    'location',
                    $location->slug,
                    $url
                );

                $jobData = array(
                    'title' => html_entity_decode($job->post_title . ' ' . $taxonomy_names[0]),
                    'date' => format_date($job->post_date),
                    'referencenumber' => $job->ID . '00' . $location->term_taxonomy_id,
                    'requisitionid' => $job->ID . '00' . $location->term_taxonomy_id,
                    'url' => $job_url,
                    'company' => 'Network Rail',
                    'city' => $address['city'],
                    'state' => $address['state'],
                    'country' => 'GB',
                    'postalcode' => get_field('postcode', 'location_' . $location->term_taxonomy_id),
                    'email' => 'sigrecruitment@networkrail.co.uk',
                    'description' => html_entity_decode(str_replace("\r\n", '<br>', $description)),
                    'tracking_url' => $job_url,
                    'lastactivitydate' => format_date($job->post_modified)
                );
                $data['source']['jobs'][] = $jobData;
                //error_log(html_entity_decode($job->post_content));
            }
        }
    }

// Create a new DOMDocument
    global $dom;
    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->formatOutput = true;

// Create the root element
    $root = $dom->createElement('source');
    $dom->appendChild($root);

    arrayToXml($data['source'], $root, true);

// Save the XML to a file
    $dom->appendChild($root);
    $dom->save('indeed-feed.xml');
}

// Schedule the recurring event to run every hour
function schedule_generate_xml_file()
{
    if (!wp_next_scheduled('generate_xml_file_event')) {
        // Schedule the event to run every hour (3600 seconds)
        wp_schedule_event(time(), 'hourly', 'generate_xml_file_event');
    }
}

// Hook the scheduling function to the 'init' action (runs once when WordPress loads)
add_action('init', 'schedule_generate_xml_file');

// Hook the generate_xml_file() function to the scheduled event
add_action('generate_xml_file_event', 'generate_xml_file');

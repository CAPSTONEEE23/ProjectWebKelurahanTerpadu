<?php

namespace App\Support;

class WilayahPorisJaya
{
    /**
     * Kode wilayah administrasi Kemendagri Kelurahan Poris Jaya
     * (36 Banten . 71 Kota Tangerang . 03 Kec. Batuceper . 1007 Kel. Poris Jaya).
     * NIK warga Batuceper berawalan 367103 sesuai tiga bagian pertama kode ini.
     */
    public const KODE_WILAYAH = '36.71.03.1007';

    public const KODE_POS = '15122';

    /**
     * Titik koordinat Kantor Kelurahan Poris Jaya, Kec. Batuceper, Kota Tangerang
     * (di dalam batas administratif resmi Kelurahan Poris Jaya).
     */
    public const KANTOR_LAT = -6.17517871;
    public const KANTOR_LNG = 106.67514093;

    /**
     * Titik tengah visual poligon wilayah Kelurahan Poris Jaya.
     */
    public const CENTER_LAT = -6.172500;
    public const CENTER_LNG = 106.676600;

    /**
     * Batas geser peta (maxBounds) agar tetap terfokus di sekitar Kelurahan Poris Jaya.
     * Format: [[south, west], [north, east]]
     */
    public const MAX_BOUNDS = [
        [-6.1880, 106.6635],
        [-6.1555, 106.6900],
    ];

    /**
     * Toleransi jarak garis perbatasan dalam derajat (~35 meter) untuk jalan perbatasan.
     */
    public const BORDER_TOLERANCE_DEG = 0.00032;

    /**
     * Poligon batas administratif resmi Kelurahan Poris Jaya (OpenStreetMap Relation #11220147).
     * Format GeoJSON standar: [longitude, latitude].
     *
     * @var array<int, array{0: float, 1: float}>
     */
    public const POLYGON_LNG_LAT = [
        [106.6719412, -6.1802285],
        [106.6720066, -6.1802372],
        [106.6722561, -6.1802844],
        [106.6723370, -6.1803012],
        [106.6723842, -6.1803349],
        [106.6724112, -6.1803518],
        [106.6724651, -6.1803619],
        [106.6727618, -6.1804157],
        [106.6728428, -6.1804191],
        [106.6728866, -6.1804090],
        [106.6729338, -6.1803853],
        [106.6729945, -6.1803583],
        [106.6730113, -6.1803212],
        [106.6730214, -6.1802706],
        [106.6731056, -6.1798827],
        [106.6735405, -6.1799433],
        [106.6735741, -6.1796869],
        [106.6737451, -6.1797053],
        [106.6738157, -6.1791757],
        [106.6738393, -6.1791386],
        [106.6739000, -6.1791150],
        [106.6740045, -6.1790981],
        [106.6740719, -6.1790643],
        [106.6741090, -6.1790171],
        [106.6741393, -6.1789395],
        [106.6742268, -6.1785988],
        [106.6742371, -6.1785630],
        [106.6748069, -6.1785932],
        [106.6749754, -6.1785729],
        [106.6750327, -6.1785729],
        [106.6753598, -6.1786706],
        [106.6762056, -6.1788945],
        [106.6762736, -6.1789023],
        [106.6763993, -6.1784010],
        [106.6764487, -6.1782112],
        [106.6768302, -6.1783286],
        [106.6776020, -6.1785526],
        [106.6777823, -6.1779171],
        [106.6780017, -6.1771917],
        [106.6780421, -6.1770727],
        [106.6783354, -6.1759133],
        [106.6785001, -6.1750201],
        [106.6786199, -6.1744109],
        [106.6787529, -6.1739409],
        [106.6788897, -6.1733336],
        [106.6790328, -6.1726696],
        [106.6792259, -6.1719164],
        [106.6793236, -6.1715454],
        [106.6793905, -6.1712208],
        [106.6794264, -6.1709014],
        [106.6795261, -6.1704148],
        [106.6796995, -6.1698035],
        [106.6798843, -6.1690359],
        [106.6799812, -6.1686020],
        [106.6800574, -6.1683211],
        [106.6800926, -6.1681475],
        [106.6801700, -6.1678689],
        [106.6804436, -6.1667146],
        [106.6806236, -6.1658459],
        [106.6807191, -6.1654289],
        [106.6808000, -6.1651662],
        [106.6809446, -6.1645261],
        [106.6811225, -6.1641380],
        [106.6812956, -6.1637511],
        [106.6813561, -6.1635508],
        [106.6813611, -6.1634855],
        [106.6813560, -6.1634126],
        [106.6813468, -6.1633283],
        [106.6813038, -6.1627842],
        [106.6813446, -6.1623051],
        [106.6813569, -6.1621958],
        [106.6811884, -6.1622811],
        [106.6810229, -6.1623298],
        [106.6807180, -6.1623714],
        [106.6804196, -6.1624978],
        [106.6800092, -6.1627002],
        [106.6792861, -6.1630425],
        [106.6790160, -6.1632075],
        [106.6786419, -6.1633812],
        [106.6787371, -6.1636262],
        [106.6790220, -6.1641929],
        [106.6791051, -6.1643882],
        [106.6791014, -6.1645570],
        [106.6790526, -6.1647854],
        [106.6789061, -6.1656664],
        [106.6785628, -6.1676631],
        [106.6783827, -6.1679212],
        [106.6783187, -6.1681481],
        [106.6780908, -6.1686291],
        [106.6778479, -6.1695152],
        [106.6776486, -6.1702121],
        [106.6762028, -6.1704458],
        [106.6755275, -6.1705523],
        [106.6755276, -6.1706853],
        [106.6752559, -6.1713065],
        [106.6743274, -6.1726718],
        [106.6740578, -6.1730830],
        [106.6735927, -6.1737396],
        [106.6731728, -6.1744066],
        [106.6728488, -6.1748764],
        [106.6727878, -6.1750582],
        [106.6725953, -6.1752193],
        [106.6726237, -6.1755647],
        [106.6727390, -6.1755833],
        [106.6726267, -6.1762170],
        [106.6724695, -6.1771935],
        [106.6724059, -6.1775929],
        [106.6723051, -6.1782524],
        [106.6722415, -6.1786937],
        [106.6721725, -6.1790659],
        [106.6721002, -6.1794455],
        [106.6720100, -6.1798230],
        [106.6719649, -6.1800835],
        [106.6719412, -6.1802285],
    ];

    /**
     * Objek GeoJSON Feature untuk layer batas administratif di Leaflet.
     */
    public static function geoJson(): array
    {
        return [
            'type' => 'Feature',
            'properties' => [
                'name' => 'Kelurahan Poris Jaya',
                'kecamatan' => 'Batuceper',
                'kota' => 'Kota Tangerang',
                'kode_wilayah' => self::KODE_WILAYAH,
                'osm_id' => 11220147,
            ],
            'geometry' => [
                'type' => 'Polygon',
                'coordinates' => [self::POLYGON_LNG_LAT],
            ],
        ];
    }

    /**
     * Paket konfigurasi siap pakai untuk komponen peta Leaflet di frontend.
     */
    public static function leafletConfig(): array
    {
        return [
            'kantor' => [self::KANTOR_LAT, self::KANTOR_LNG],
            'center' => [self::CENTER_LAT, self::CENTER_LNG],
            'maxBounds' => self::MAX_BOUNDS,
            'toleranceDeg' => self::BORDER_TOLERANCE_DEG,
            'polygonLngLat' => self::POLYGON_LNG_LAT,
            'geojson' => self::geoJson(),
        ];
    }

    /**
     * Memeriksa apakah titik (lat, lng) berada di dalam poligon Kelurahan Poris Jaya
     * (dengan toleransi tipis di garis perbatasan agar kejadian di jalan batas tetap valid).
     */
    public static function isInside(float $lat, float $lng, float $toleranceDeg = self::BORDER_TOLERANCE_DEG): bool
    {
        $ring = self::POLYGON_LNG_LAT;
        $count = count($ring);

        // 1. Ray-Casting Point-in-Polygon
        $inside = false;
        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            $xi = $ring[$i][0];
            $yi = $ring[$i][1];
            $xj = $ring[$j][0];
            $yj = $ring[$j][1];

            $intersect = (($yi > $lat) !== ($yj > $lat))
                && ($lng < ($xj - $xi) * ($lat - $yi) / (($yj - $yi) ?: 1e-12) + $xi);

            if ($intersect) {
                $inside = !$inside;
            }
        }

        if ($inside) {
            return true;
        }

        // 2. Cek toleransi jarak ke segmen batas terluar (untuk jalan di tepi batas kelurahan)
        if ($toleranceDeg <= 0) {
            return false;
        }

        $tolSq = $toleranceDeg * $toleranceDeg;
        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            $distSq = self::pointToSegmentDistSq(
                $lng,
                $lat,
                $ring[$j][0],
                $ring[$j][1],
                $ring[$i][0],
                $ring[$i][1]
            );
            if ($distSq <= $tolSq) {
                return true;
            }
        }

        return false;
    }

    /**
     * Jarak kuadrat titik (px, py) ke segmen garis (x1, y1)-(x2, y2).
     */
    private static function pointToSegmentDistSq(
        float $px,
        float $py,
        float $x1,
        float $y1,
        float $x2,
        float $y2
    ): float {
        $dx = $x2 - $x1;
        $dy = $y2 - $y1;
        $lenSq = $dx * $dx + $dy * $dy;

        if ($lenSq === 0.0) {
            return ($px - $x1) ** 2 + ($py - $y1) ** 2;
        }

        $t = max(0.0, min(1.0, (($px - $x1) * $dx + ($py - $y1) * $dy) / $lenSq));
        $projX = $x1 + $t * $dx;
        $projY = $y1 + $t * $dy;

        return ($px - $projX) ** 2 + ($py - $projY) ** 2;
    }
}

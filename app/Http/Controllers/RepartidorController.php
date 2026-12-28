<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RepartidorController extends Controller
{
    private int $id_sucursal = 1;

    public function index()
    {
        $user = Auth::user();
        $repartidores = $this->getRepartidoresActivos();

        // Vista de repartidor: solo sus pedidos en móvil
        if ($user->id_ca == 3) {
            $pedidos = $this->getPedidosDeRepartidor($user->id_emp);
            return view('Repartidor.mipedidos', compact('pedidos', 'user'));
        }

        // Vista admin/recepcionista: todos los pedidos del día
        $pedidos = $this->getPedidosHoy();
        $statsRepartidores = $this->getStatsRepartidores();
        return view('Repartidor.index', compact('pedidos', 'repartidores', 'statsRepartidores'));
    }

    // AJAX: estado actualizado
    public function getEstado()
    {
        $user = Auth::user();

        if ($user->id_ca == 3) {
            return response()->json($this->getPedidosDeRepartidor($user->id_emp));
        }

        return response()->json([
            'pedidos'            => $this->getPedidosHoy(),
            'repartidores'       => $this->getRepartidoresActivos(),
            'statsRepartidores'  => $this->getStatsRepartidores(),
        ]);
    }

    // Admin asigna un repartidor a un pedido
    public function asignar(Request $request)
    {
        $request->validate([
            'id_pdomicilio'  => 'required|integer',
            'id_repartidor'  => 'required|integer',
        ]);

        $pedido = DB::table('PDomicilio')->where('id_pdomicilio', $request->id_pdomicilio)->first();
        if (!$pedido) return response()->json(['error' => 'Pedido no encontrado'], 404);

        DB::table('PDomicilio')->where('id_pdomicilio', $request->id_pdomicilio)->update([
            'id_repartidor'  => $request->id_repartidor,
            'status_reparto' => 1,
            'asignado_at'    => now(),
        ]);

        return response()->json(['success' => true]);
    }

    // Paso 1: Repartidor acepta/toma el pedido
    public function tomar(Request $request)
    {
        $user = Auth::user();
        $request->validate(['id_pdomicilio' => 'required|integer']);

        $pedido = DB::table('PDomicilio')->where('id_pdomicilio', $request->id_pdomicilio)->first();
        if (!$pedido) return response()->json(['error' => 'No encontrado'], 404);

        if ($pedido->status_reparto == 0 || $pedido->id_repartidor == $user->id_emp) {
            DB::table('PDomicilio')->where('id_pdomicilio', $request->id_pdomicilio)->update([
                'id_repartidor'  => $user->id_emp,
                'status_reparto' => 1,
                'asignado_at'    => $pedido->asignado_at ?: now(),
            ]);
            return response()->json(['success' => true]);
        }

        return response()->json(['error' => 'Este pedido ya fue tomado por otro repartidor'], 422);
    }

    // Paso 2: Repartidor sale a entregar (en camino)
    public function salir(Request $request)
    {
        $user = Auth::user();
        $request->validate(['id_pdomicilio' => 'required|integer']);

        $q = DB::table('PDomicilio')
            ->where('id_pdomicilio', $request->id_pdomicilio)
            ->where('status_reparto', 1);

        if ($user->id_ca == 3) {
            $q->where('id_repartidor', $user->id_emp);
        }

        $updated = $q->update([
            'status_reparto' => 2,
            'salida_at'      => now(),
        ]);

        if (!$updated) return response()->json(['error' => 'No se pudo actualizar'], 422);
        return response()->json(['success' => true]);
    }

    // Paso 3: Repartidor entrega al cliente
    public function entregar(Request $request)
    {
        $user = Auth::user();
        $request->validate(['id_pdomicilio' => 'required|integer']);

        $q = DB::table('PDomicilio')
            ->where('id_pdomicilio', $request->id_pdomicilio)
            ->where('status_reparto', 2);

        if ($user->id_ca == 3) {
            $q->where('id_repartidor', $user->id_emp);
        }

        $updated = $q->update([
            'status_reparto' => 3,
            'entregado_at'   => now(),
        ]);

        if (!$updated) return response()->json(['error' => 'No se pudo actualizar'], 422);
        return response()->json(['success' => true]);
    }

    // Admin reasigna a otro repartidor
    public function reasignar(Request $request)
    {
        $request->validate([
            'id_pdomicilio' => 'required|integer',
            'id_repartidor' => 'required|integer',
        ]);

        $pedido = DB::table('PDomicilio')->where('id_pdomicilio', $request->id_pdomicilio)->first();
        if (!$pedido) return response()->json(['error' => 'No encontrado'], 404);
        if ($pedido->status_reparto == 3) {
            return response()->json(['error' => 'No se puede reasignar un pedido entregado'], 422);
        }

        DB::table('PDomicilio')->where('id_pdomicilio', $request->id_pdomicilio)->update([
            'id_repartidor'  => $request->id_repartidor,
            'status_reparto' => 1,
            'asignado_at'    => now(),
            'salida_at'      => null,
        ]);

        return response()->json(['success' => true]);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    private function getPedidosHoy(): array
    {
        $hoy = Carbon::today()->toDateString();

        $pedidos = DB::table('PDomicilio as p')
            ->join('Venta as v', 'v.id_venta', '=', 'p.id_venta')
            ->leftJoin('Clientes as c', 'c.id_clie', '=', 'p.id_clie')
            ->leftJoin('Direcciones as d', 'd.id_dir', '=', 'p.id_dir')
            ->leftJoin('Empleados as e', 'e.id_emp', '=', 'p.id_repartidor')
            ->where('v.id_suc', $this->id_sucursal)
            ->whereRaw('DATE(v.fecha_hora) = ?', [$hoy])
            ->select(
                'p.id_pdomicilio', 'p.status_reparto', 'p.id_repartidor',
                'p.asignado_at', 'p.salida_at', 'p.entregado_at',
                'v.id_venta', 'v.total', 'v.fecha_hora', 'v.comentarios',
                'c.nombre as cliente', 'c.telefono',
                'd.calle', 'd.colonia', 'd.referencia', 'd.manzana', 'd.lote',
                'e.nombre as repartidor_nombre'
            )
            ->orderBy('p.status_reparto')
            ->orderBy('v.fecha_hora')
            ->get();

        return $this->agregarItemsCount($pedidos);
    }

    private function getPedidosDeRepartidor(int $id_emp): array
    {
        $hoy = Carbon::today()->toDateString();

        $pedidos = DB::table('PDomicilio as p')
            ->join('Venta as v', 'v.id_venta', '=', 'p.id_venta')
            ->leftJoin('Clientes as c', 'c.id_clie', '=', 'p.id_clie')
            ->leftJoin('Direcciones as d', 'd.id_dir', '=', 'p.id_dir')
            ->where('v.id_suc', $this->id_sucursal)
            ->whereRaw('DATE(v.fecha_hora) = ?', [$hoy])
            ->where(function ($q) use ($id_emp) {
                $q->where('p.id_repartidor', $id_emp)
                  ->orWhere('p.status_reparto', 0);
            })
            ->where('p.status_reparto', '<>', 3)
            ->select(
                'p.id_pdomicilio', 'p.status_reparto', 'p.id_repartidor',
                'p.asignado_at', 'p.salida_at',
                'v.id_venta', 'v.total', 'v.fecha_hora', 'v.comentarios',
                'c.nombre as cliente', 'c.telefono',
                'd.calle', 'd.colonia', 'd.referencia', 'd.manzana', 'd.lote'
            )
            ->orderBy('p.status_reparto')
            ->orderBy('v.fecha_hora')
            ->get();

        return $this->agregarItemsCount($pedidos);
    }

    private function agregarItemsCount($pedidos): array
    {
        $ventaIds = $pedidos->pluck('id_venta')->filter()->unique()->values();
        if ($ventaIds->isEmpty()) return $pedidos->toArray();

        $detalles = DB::table('DetalleVenta')
            ->whereIn('id_venta', $ventaIds)
            ->where('status', 1)
            ->get()
            ->groupBy('id_venta');

        return $pedidos->map(function ($p) use ($detalles) {
            $items = $detalles->get($p->id_venta, collect());
            $p->items_count = (int) $items->sum('cantidad');
            $p->items = $items->map(fn($it) => [
                'cantidad' => (int) $it->cantidad,
                'nombre'   => $this->resolveNombre($it) ?? 'Producto',
            ])->values()->all();
            return $p;
        })->toArray();
    }

    private function resolveNombre($d): ?string
    {
        if (!empty($d->id_pizza)) {
            $esp = DB::table('Pizzas')->join('Especialidades', 'Pizzas.id_esp', '=', 'Especialidades.id_esp')
                ->where('Pizzas.id_pizza', $d->id_pizza)->value('Especialidades.nombre');
            return $esp ? "Pizza $esp" : 'Pizza';
        }
        if (!empty($d->id_hamb))     return DB::table('Hamburguesas')->where('id_hamb', $d->id_hamb)->value('paquete') ?? 'Hamburguesa';
        if (!empty($d->id_alis))     return DB::table('Alitas')->where('id_alis', $d->id_alis)->value('orden') ?? 'Alitas';
        if (!empty($d->id_cos))      return DB::table('Costillas')->where('id_cos', $d->id_cos)->value('orden') ?? 'Costillas';
        if (!empty($d->id_spag))     return DB::table('Spaguetty')->where('id_spag', $d->id_spag)->value('orden') ?? 'Spaguetti';
        if (!empty($d->id_papa))     return DB::table('OrdenDePapas')->where('id_papa', $d->id_papa)->value('orden') ?? 'Papas';
        if (!empty($d->id_refresco)) return DB::table('Refrescos')->where('id_refresco', $d->id_refresco)->value('nombre') ?? 'Refresco';
        if (!empty($d->id_maris))    return DB::table('PizzasMariscos')->where('id_maris', $d->id_maris)->value('nombre') ?? 'Mariscos';
        if (!empty($d->id_rec))      return 'Pizza Rectangular';
        if (!empty($d->id_barr))     return 'Pizza Barra';
        if (!empty($d->id_paquete))  return 'Paquete';
        if (!empty($d->id_magno))    return 'Pizza Magno';
        return null;
    }

    private function getRepartidoresActivos(): array
    {
        return DB::table('Empleados')
            ->where('id_ca', 3)
            ->where('status', 1)
            ->select('id_emp', 'nombre', 'nickName')
            ->get()
            ->toArray();
    }

    // Stats del día por repartidor (entregados, tiempo promedio)
    private function getStatsRepartidores(): array
    {
        $hoy = Carbon::today()->toDateString();

        return DB::table('PDomicilio as p')
            ->join('Venta as v', 'v.id_venta', '=', 'p.id_venta')
            ->join('Empleados as e', 'e.id_emp', '=', 'p.id_repartidor')
            ->where('v.id_suc', $this->id_sucursal)
            ->whereRaw('DATE(v.fecha_hora) = ?', [$hoy])
            ->whereNotNull('p.id_repartidor')
            ->select(
                'e.id_emp',
                'e.nombre',
                DB::raw('SUM(CASE WHEN p.status_reparto = 3 THEN 1 ELSE 0 END) as entregados'),
                DB::raw('SUM(CASE WHEN p.status_reparto IN (1,2) THEN 1 ELSE 0 END) as activos'),
                DB::raw('AVG(CASE WHEN p.status_reparto = 3 AND p.salida_at IS NOT NULL AND p.entregado_at IS NOT NULL
                                  THEN TIMESTAMPDIFF(MINUTE, p.salida_at, p.entregado_at) END) as min_promedio')
            )
            ->groupBy('e.id_emp', 'e.nombre')
            ->get()
            ->toArray();
    }
}

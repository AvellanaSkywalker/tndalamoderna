<script setup>
import {ref,onMounted} from 'vue';
import api from '../api/client';
import {list,message,money} from './catalog';
const props=defineProps({section:String});
const rows=ref([]),daily=ref(null),weekly=ref(null),error=ref(''),busy=ref(false),selected=ref(null),customers=ref([]),customer=ref('');
function day(d){return [d.getFullYear(),String(d.getMonth()+1).padStart(2,'0'),String(d.getDate()).padStart(2,'0')].join('-')}
const end=ref(day(new Date())),start=ref(day(new Date(Date.now()-6*86400000)));
async function load(){busy.value=true;error.value='';
try{if(props.section==='reportes'){[daily.value,weekly.value]=await Promise.all([list('ventas/reportes/corte-diario?fecha='+end.value),list('ventas/reportes/semanal?fecha_inicio='+start.value+'&fecha_fin='+end.value)])}
else if(props.section==='ventas'){[rows.value,customers.value]=await Promise.all([list('ventas'),list('clientes')])}
else{rows.value=await list('alertas-charola')}}catch(e){error.value=message(e)}finally{busy.value=false}}
onMounted(load);
async function act(path,method,body){busy.value=true;error.value='';try{await api.request({url:path,method,data:body});selected.value=null;await load()}catch(e){error.value=message(e)}finally{busy.value=false}}
function cancel(s){if(confirm('¿Anular la venta #'+s.ID_Venta+' y devolver las unidades al inventario?'))act('/ventas/'+s.ID_Venta,'delete')}
</script>
<template><p v-if="error" class="error" role="alert">{{error}}</p>
<form v-if="section==='reportes'" class="toolbar" @submit.prevent="load"><label>Desde<input type="date" v-model="start" :max="end" required></label><label>Hasta<input type="date" v-model="end" :min="start" required></label><button class="primary" :disabled="busy">Consultar</button></form><button v-else :disabled="busy" @click="load">Actualizar</button>
<template v-if="section==='reportes' && daily && weekly"><div class="panel"><h2>Corte diario · {{daily.fecha}}</h2><div class="metrics"><label>Efectivo en caja<strong>{{money(daily.efectivo_en_caja)}}</strong></label><label>Ventas<strong>{{daily.total_ventas}}</strong></label><label>Anulaciones<strong>{{money(daily.total_anulado)}}</strong></label></div></div>
<div class="panel"><h2>Ventas del período</h2><p>{{weekly.resumen?.total_ventas}} ventas · {{money(weekly.resumen?.monto_total)}}</p><div class="line" v-for="p in weekly.productos_vendidos"><strong>{{p.producto}}</strong><span>{{p.cantidad_vendida}} uds. · {{money(p.ingresos)}}</span></div></div></template>
<div v-if="section==='ventas'" class="panel scroll"><table><thead><tr><th>Folio</th><th>Fecha</th><th>Total</th><th>Estado</th><th>Acciones</th></tr></thead><tbody><tr v-for="s in rows" :key="s.ID_Venta"><td>#{{s.ID_Venta}}</td><td>{{s.Fecha_y_Hora_Venta}}</td><td>{{money(s.Total)}}</td><td>{{s.Fecha_Anulacion?'Anulada':'Registrada'}}</td><td><button @click="selected=s;customer=s.ID_Cliente">Ver detalle</button></td></tr></tbody></table><p v-if="!busy&&!rows.length">Aún no hay ventas registradas.</p></div>
<div v-if="selected" class="panel"><h2>Venta #{{selected.ID_Venta}}</h2><div class="line" v-for="d in selected.details"><strong>{{d.product?.Nombre_Producto}}</strong><span>{{d.Cantidad}} × {{money(d.Precio_Unitario)}}</span></div><div class="actions"><a :href="'/api/ventas/'+selected.ID_Venta+'/pdf'">Descargar PDF</a><button v-if="!selected.Fecha_Anulacion" :disabled="busy" @click="cancel(selected)">Anular venta</button><button @click="selected=null">Cerrar</button></div><form v-if="!selected.Fecha_Anulacion" class="toolbar" @submit.prevent="act('/ventas/'+selected.ID_Venta,'put',{ID_Cliente:customer})"><label>Cliente<select v-model="customer" required><option v-for="c in customers" :value="c.ID_Cliente">{{c.Nombre}} {{c.Apellido_Paterno}}</option></select></label><button :disabled="busy||customer===selected.ID_Cliente">Corregir cliente</button></form></div>
<div v-if="section==='alertas'" class="panel"><h2>Bandeja de alertas</h2><div class="line" v-for="a in rows"><div><strong>{{a.Mensaje}}</strong><small>{{a.Fecha_Generada}}</small></div><button v-if="!a.Resuelta" :disabled="busy" @click="act('/alertas-charola/'+a.ID_Alerta+'/resolver','patch')">Resolver</button><span v-else>Resuelta</span></div><p v-if="!busy&&!rows.length">La bandeja está vacía.</p></div></template>

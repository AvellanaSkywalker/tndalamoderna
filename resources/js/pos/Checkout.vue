<script setup>
import {computed,ref,onMounted,onActivated} from 'vue';
import api from '../api/client';
import {list,message,money} from './catalog';
const props=defineProps({revision:Number});
const products=ref([]),customers=ref([]),cart=ref({}),customer=ref(''),payment=ref(''),search=ref(''),filter=ref('Todos'),busy=ref(false),loading=ref(true),error=ref(''),receipt=ref(null);
const lines=computed(()=>Object.values(cart.value)),units=computed(()=>lines.value.reduce((s,l)=>s+l.qty,0));
const total=computed(()=>lines.value.reduce((s,l)=>s+l.qty*Math.round(l.price*100),0));
const paid=computed(()=>Math.round(Number(payment.value)*100));
const filtered=computed(()=>products.value.filter(p=>p.Producto_Activo && p.Nombre_Producto.toLowerCase().includes(search.value.toLowerCase()) && (filter.value==='Todos'||(filter.value==='Disponibles'?p.Cantidad>0:p.Cantidad<=5))));
async function refresh(){loading.value=true;try{[products.value,customers.value]=await Promise.all([list('productos'),list('clientes')]);
 for(const l of lines.value){const p=products.value.find(p=>p.ID_Producto===l.id);if(!p?.Producto_Activo||!p.Cantidad) delete cart.value[l.id];else{l.qty=Math.min(l.qty,p.Cantidad);l.price=Number(p.Precio_Venta)}}}catch(e){error.value=message(e)}finally{loading.value=false}}
onActivated(refresh);
function add(p){if(busy.value||!p.Cantidad)return;let l=cart.value[p.ID_Producto];if(!l) l=cart.value[p.ID_Producto]={id:p.ID_Producto,name:p.Nombre_Producto,price:Number(p.Precio_Venta),qty:0};if(l.qty<p.Cantidad)l.qty++;receipt.value=null}
function minus(l){if(--l.qty===0)delete cart.value[l.id]}
async function charge(){if(busy.value||!lines.value.length||!customer.value||paid.value<total.value)return;
 busy.value=true;error.value='';try{const {data}=await api.post('/ventas',{ID_Cliente:customer.value,Total:total.value/100,Pago:paid.value/100,Cambio:(paid.value-total.value)/100,Detalles:lines.value.map(l=>({ID_Producto:l.id,Cantidad:l.qty,Precio_Unitario:l.price,Subtotal:Math.round(l.price*100)*l.qty/100}))});
 receipt.value=data.data;cart.value={};payment.value='';await refresh()}catch(e){error.value=message(e)}finally{busy.value=false}}
</script>
<template><p v-if="error" class="error" role="alert">{{error}} <button @click="refresh">Actualizar</button></p>
<div class="checkout"><section><div class="toolbar"><input class="search" v-model="search" placeholder="Buscar producto por nombre…" aria-label="Buscar producto"></div>
<div class="filters"><button v-for="f in ['Todos','Disponibles','Stock bajo']" :class="{selected:filter===f}" @click="filter=f">{{f}}</button></div>
<div class="section-title"><h2>Catálogo</h2><small>{{filtered.length}} productos</small></div><p v-if="loading">Cargando catálogo…</p>
<div class="cards"><button class="product" v-for="p in filtered" :key="p.ID_Producto" :disabled="busy||!p.Cantidad||cart[p.ID_Producto]?.qty>=p.Cantidad" @click="add(p)">
<small :class="{low:p.Cantidad<=5}">{{p.Cantidad}} en stock</small><strong>{{p.Nombre_Producto}}</strong><span>{{money(p.Precio_Venta)}} <b aria-hidden="true">＋</b></span></button></div><p v-if="!loading&&!filtered.length">Sin productos para esta búsqueda.</p></section>
<aside class="ticket panel"><div class="section-title"><h2>Venta actual</h2><small>{{units}} uds.</small></div>
<div v-if="receipt" class="success" role="status">Venta #{{receipt.sale_id}} registrada. Cambio {{money(receipt.change)}}. <a :href="'/api/ventas/'+receipt.sale_id+'/pdf'">Descargar comprobante</a></div>
<p v-if="!lines.length" class="empty">Selecciona un producto del catálogo para iniciar la venta.</p>
<div v-for="l in lines" :key="l.id" class="line"><div><strong>{{l.name}}</strong><small>{{money(l.price)}} por unidad</small></div><div><button :disabled="busy" :aria-label="'Quitar una unidad de '+l.name" @click="minus(l)">−</button> {{l.qty}} <button :aria-label="'Agregar una unidad de '+l.name" :disabled="busy||l.qty>=products.find(p=>p.ID_Producto===l.id)?.Cantidad" @click="add(products.find(p=>p.ID_Producto===l.id))">+</button></div></div>
<form @submit.prevent="charge"><label>Cliente<select v-model="customer" required><option value="" disabled>Selecciona un cliente</option><option v-for="c in customers.filter(c=>c.Cliente_Activo)" :value="c.ID_Cliente">{{c.Nombre}} {{c.Apellido_Paterno}}</option></select></label><a href="#clientes">Agregar cliente</a>
<div class="sum"><span>Total</span><strong>{{money(total/100)}}</strong></div><label>Efectivo recibido<input v-model="payment" type="number" step=".01" :min="total/100" placeholder="0.00" required></label><p>Cambio <strong>{{money(Math.max(0,paid-total)/100)}}</strong></p><button class="primary full" :disabled="busy||loading||!units||!customer||paid<total">{{busy?'Registrando…':'Cobrar venta'}}</button></form>
</aside></div></template>

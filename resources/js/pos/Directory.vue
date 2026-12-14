<script setup>
import {ref,computed,onMounted} from 'vue';
import api from '../api/client';
import {directories,list,message,money} from './catalog';
const props=defineProps({section:String});
const emit=defineEmits(['changed']);
const cfg=directories[props.section], path=cfg.path||props.section;
const rows=ref([]), suppliers=ref([]), search=ref(''), form=ref(null), editing=ref(null), busy=ref(false), error=ref(''), note=ref('');
const fields=computed(()=>cfg.fields.filter(f=>!editing.value || !f.createOnly));
const visible=computed(()=>rows.value.filter(r=>cfg.columns.some(k=>String(r[k]).toLowerCase().includes(search.value.toLowerCase()))));
const label=k=>cfg.fields.find(f=>(f.source||f.key)===k)?.label||k;
async function load(){rows.value=await list(path); if(path==='productos') suppliers.value=await list('proveedores')}
onMounted(()=>load().catch(e=>error.value=message(e)));
function open(row){editing.value=row; error.value=''; note.value=''; form.value={};
 for(const f of fields.value){let v=row?.[f.source||f.key]??(f.type==='checkbox'?true:''); if(f.type==='date') v=String(v).slice(0,10); form.value[f.key]=v}}
async function save(){busy.value=true; error.value='';
 try{if(editing.value) await api.put('/'+path+'/'+editing.value[cfg.id],form.value); else await api.post('/'+path,form.value);
 form.value=null; note.value='Guardado correctamente.'; emit('changed'); await load()}catch(e){error.value=message(e)}finally{busy.value=false}}
async function remove(row){if(!confirm('¿Eliminar este '+cfg.single+'?'))return;busy.value=true;error.value='';
 try{await api.delete('/'+path+'/'+row[cfg.id]);note.value='Registro eliminado.';emit('changed');await load()}catch(e){error.value=message(e)}finally{busy.value=false}}
</script>
<template><div class="toolbar"><input v-model="search" aria-label="Buscar registros" placeholder="Buscar en la lista"><button class="primary" @click="open(null)">＋ Agregar {{cfg.single}}</button></div>
<p v-if="error" class="error" role="alert">{{error}}</p><p v-if="note" role="status">{{note}}</p>
<form v-if="form" class="panel" @submit.prevent="save"><h2>{{editing?'Editar':'Agregar'}} {{cfg.single}}</h2><div class="fields"><label v-for="f in fields" :key="f.key">{{f.label}}
<select v-if="f.type==='supplier'" v-model="form[f.key]" required><option disabled value="">Selecciona un proveedor</option><option v-for="s in suppliers" :value="s.ID_Proveedor">{{s.Nombre_Proveedor}}</option></select>
<input v-else-if="f.type==='checkbox'" type="checkbox" v-model="form[f.key]">
<input v-else v-model="form[f.key]" :type="f.type" :required="!f.optional" :step="f.step" :min="f.min??(f.type==='number'?0:undefined)" :max="f.max" :pattern="f.pattern"></label></div>
<div class="actions"><button class="primary" :disabled="busy">Guardar</button><button type="button" :disabled="busy" @click="form=null">Cancelar</button></div></form>
<div class="panel scroll"><table><thead><tr><th v-for="k in cfg.columns">{{label(k)}}</th><th>Acciones</th></tr></thead><tbody><tr v-for="row in visible" :key="row[cfg.id]"><td v-for="k in cfg.columns">{{k==='Precio_Venta'?money(row[k]):row[k]}}</td><td><button :disabled="busy" @click="open(row)">Editar</button> <button :disabled="busy" @click="remove(row)">Eliminar</button></td></tr></tbody></table><p v-if="!visible.length">Sin registros que mostrar.</p></div></template>

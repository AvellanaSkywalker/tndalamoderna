<script setup>
import {onMounted,onUnmounted,ref} from 'vue';
import Checkout from './Checkout.vue';
import Directory from './Directory.vue';
import Operations from './Operations.vue';
import {directories,titles} from './catalog';
function route(){const key=location.hash.slice(1)||location.pathname.slice(1);return Object.hasOwn(titles,key)?key:'caja'}
const section=ref(route());
function navigate(){section.value=route();document.title=titles[section.value]+' · La Moderna'}
onMounted(()=>{navigate();window.addEventListener('hashchange',navigate)});
onUnmounted(()=>window.removeEventListener('hashchange',navigate));
</script>
<template><div class="workspace"><aside class="sidebar"><div class="brand"><span class="mark">M</span><div>La Moderna<small>Administración de tienda</small></div></div><nav aria-label="Menú principal"><a v-for="(title,key) in titles" :href="'#'+key" :aria-current="section===key?'page':undefined">{{title}}</a></nav></aside><main><header><div><small>Tienda La Moderna</small><h1>{{titles[section]}}</h1></div><time>{{new Date().toLocaleDateString('es-MX',{day:'numeric',month:'long',year:'numeric'})}}</time></header><KeepAlive><Checkout v-if="section==='caja'"/></KeepAlive><Directory v-if="directories[section]" :key="section" :section="section"/><Operations v-else-if="section!=='caja'" :key="section" :section="section"/></main></div></template>

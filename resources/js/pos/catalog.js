import api from '../api/client';
export const money = value => new Intl.NumberFormat('es-MX', {style:'currency', currency:'MXN'}).format(value);
export const message = e => Object.values(e.response?.data?.errors || {}).flat().join(' ') || e.response?.data?.message || 'No se pudo conectar con la tienda.';
export async function list(path) {
  const {data} = await api.get('/' + path);
  return Array.isArray(data) ? data : data.data;
}
const field = (key,label,type='text',extra={}) => ({key,label,type,...extra});
export const directories = {
 clientes: {single:'cliente',id:'ID_Cliente',columns:['Nombre','Apellido_Paterno','Numero_Telefono'],fields:[
 field('Nombre','Nombre'),field('Apellido_Paterno','Apellido paterno'),field('Apellido_Materno','Apellido materno'),field('Numero_Telefono','Teléfono','tel',{pattern:'[0-9]{10}'}),field('Cliente_Activo','Cliente activo','checkbox')]},
 proveedores:{single:'proveedor',id:'ID_Proveedor',columns:['Nombre_Proveedor','Telefono_Proveedor','Ciudad_Delegacion'],fields:[
 field('Nombre_Proveedor','Nombre del proveedor'),field('Descripcion_Proveedor','Descripción','text',{optional:true}),field('Telefono_Proveedor','Teléfono','tel',{pattern:'[0-9]{10,15}'}),field('Calle','Calle'),field('Numero_Calle','Número exterior'),field('Codigo_Postal','Código postal','number',{min:1000,max:99999}),field('Ciudad_Delegacion','Ciudad o delegación'),field('Proveedor_Activo','Proveedor activo','checkbox')]},
 lotes:{single:'lote',id:'ID_Lote',columns:['Num_Lote','Fecha_Caducidad'],fields:[field('Num_Lote','Número de lote'),field('Fecha_Caducidad','Caducidad','date')]},
 inventario:{single:'producto',id:'ID_Producto',columns:['Nombre_Producto','Precio_Venta','Cantidad'],path:'productos',fields:[
 field('nombre','Nombre del producto','text',{source:'Nombre_Producto'}),field('desc','Descripción','text',{source:'Descripcion_Producto'}),field('id_prov','Proveedor','supplier',{createOnly:true}),field('p_compra','Precio de compra','number',{source:'Precio_Compra',step:'.01'}),field('p_venta','Precio de venta','number',{source:'Precio_Venta',step:'.01'}),field('cant','Existencias','number',{source:'Cantidad'}),field('num_lote','Número de lote','text',{createOnly:true}),field('caducidad','Caducidad','date',{createOnly:true})]}
};
export const titles={caja:'Punto de venta',inventario:'Inventario',ventas:'Ventas',clientes:'Clientes',proveedores:'Proveedores',lotes:'Lotes',alertas:'Alertas',reportes:'Reportes'};

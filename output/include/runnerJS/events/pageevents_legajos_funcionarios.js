
Runner.pages.PageSettings.addPageEvent('public.legajos_funcionarios',Runner.pages.constants.PAGE_ADD,"afterPageReady",function(pageObj,proxy,pageid,inlineRow,inlineObject,row){function actualizarCamposLegajo(){var tipoCtrl=Runner.getControl(pageid,"leg_cod_tipo");if(!tipoCtrl)
return;var tipo=tipoCtrl.getValue();var anhoCtrl=Runner.getControl(pageid,"leg_anho_legajo");var horasCtrl=Runner.getControl(pageid,"leg_cantidad_horas_legajo");if(tipo==1){if(anhoCtrl)
pageObj.toggleItem("add_leg_anho_legajo",false);if(horasCtrl)
pageObj.toggleItem("add_leg_cantidad_horas_legajo",false);}else{if(anhoCtrl)
pageObj.toggleItem("add_leg_anho_legajo",true);if(horasCtrl)
pageObj.toggleItem("add_leg_cantidad_horas_legajo",true);}}
actualizarCamposLegajo();Runner.getControl(pageid,"leg_cod_tipo").on("change",function(){actualizarCamposLegajo();});;});
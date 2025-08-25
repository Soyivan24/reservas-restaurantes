const mysql = require('mysql');

const connection = mysql.createConnection({
  host: 'gondola.proxy.rlwy.net',     
  user: 'root',         
  password: 'MhyiyriMuIuRgRSroNiNJcnJrXEDRucb',          
  database: 'railway' 
});


connection.connect((err) => {
  if (err) {
    console.err('Error al conectar base de datos');
    
    return;
  }
  
  console.log("Conexion exitosa");
  
});


connection.query('select * from admin',(err,results)=>{

if(err){

  console.err('Error al mostrar la consulta',err.message)

  return;

}

console.log('Consulta:',results);


});







connection.end();


/**
 * Para executar é necessário rodar no cmd
 * npm run version
 * 
 */
const fs = require('fs');

const { generate } = require('build-number-generator');
const objVersion = { major: 1, minor: 0, build: 0, version: "1.0.0" }
const pathJsonFile = './resources/js/version.json'

const writeJson = function(objVersion){

    objVersion.version = generate(objVersion.version);

    fs.writeFile(pathJsonFile, JSON.stringify(objVersion), (err) => {
        if(err) {
            throw err;
        }
        console.log("Arquivo version.json atualizado com sucesso!");
    });
}

const setNewVersion = function(jsonStringData, objVersion){

    const JsonObj = JSON.parse(jsonStringData);
    
    ["major", "minor", "build"].forEach(element => {
        if( JsonObj.hasOwnProperty('major') == false )
            new Error("Key "+ element + "não encontrada") 
    });
    
    objVersion.build = JsonObj.build+1;

    if( objVersion.build > 30 ){
        objVersion.build = 0;
        objVersion.minor = JsonObj.minor + 1;
    }

    if( objVersion.minor > 10 ){
        objVersion.minor = 0;
        objVersion.major = JsonObj.major + 1;
    }
    
    objVersion.version = objVersion.major+"."+objVersion.minor+"."+objVersion.build;

    return objVersion;
}


if(fs.existsSync(pathJsonFile)) {

    fs.readFile(pathJsonFile, 'utf8' , (err, data) => {
        if (err) {
            console.log(err)
            return
        }
        
        try{
            
            writeJson(setNewVersion(data, objVersion))

        }catch(err){
            console.log(err)
        }
        
    })
}else{
    writeJson(objVersion)
}